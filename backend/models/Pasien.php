<?php

namespace backend\controllers;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\BadRequestHttpException;
use backend\models\Pasien;
use backend\models\Reservasi;
use backend\models\Antrean;

class PendaftaranController extends Controller
{
    /**
     * 1. Reservasi dokter untuk pasien tanpa akun
     */
    public function actionBuatReservasi()
    {
        $model = new Reservasi();

        if ($model->load(Yii::$app->request->post())) {
            $terpakai = Reservasi::find()
                ->where([
                    'dokter_id' => $model->dokter_id,
                    'tanggal_kunjungan' => $model->tanggal_kunjungan,
                ])
                ->andWhere(['<>', 'status', Reservasi::STATUS_CANCELLED])
                ->count();

            if ($terpakai >= 25) {
                Yii::$app->session->setFlash('error', 'Kuota reservasi dokter pada tanggal tersebut sudah penuh.');
            } elseif ($model->save()) {
                Yii::$app->session->setFlash('success', 'Reservasi berhasil. Kode booking: ' . $model->kode_booking);
                return $this->redirect(['detail-reservasi', 'id' => $model->id]);
            }
        }

        return $this->render('buat-reservasi', ['model' => $model]);
    }

    /**
     * 2. Daftarkan pasien (tanpa akun -> id_pengguna = null) & terbitkan antrean
     */
    public function actionDaftarkanPasien(?string $kodeBooking = null)
    {
        $reservasi = null;
        if ($kodeBooking) {
            $reservasi = Reservasi::findOne([
                'kode_booking' => $kodeBooking,
                'status' => Reservasi::STATUS_BOOKED,
            ]);
        }

        $post = Yii::$app->request->post();
        if ($post) {
            $transaction = Yii::$app->db->beginTransaction();
            try {
                $nik = $post['Pasien']['nik'] ?? null;
                $pasien = $nik ? Pasien::findOne(['nik' => $nik]) : null;

                if (!$pasien) {
                    $pasien = new Pasien();
                    // Pasien tanpa akun tidak punya id_pengguna
                    $pasien->id_pengguna = null;
                }

                if (!$pasien->load($post) || !$pasien->save()) {
                    throw new \Exception('Gagal menyimpan data pasien: ' . json_encode($pasien->errors));
                }

                $poliId = (int) ($post['poli_id'] ?? 0);
                $dokterId = (int) ($post['dokter_id'] ?? 0);
                $jenisLayanan = $post['jenis_layanan'] ?? 'UMUM';
                $tanggal = date('Y-m-d');

                $prefix = match ($jenisLayanan) {
                    'BPJS' => 'B',
                    'PRIORITAS' => 'P',
                    default => 'U',
                };

                // Gunakan primary key pasien (sesuaikan jika PK tabel pasien bukan 'id')
                $pasienPk = $pasien->getPrimaryKey();

                $antrean = new Antrean([
                    'pasien_id' => $pasienPk,
                    'poli_id' => $poliId,
                    'dokter_id' => $dokterId,
                    'tanggal_antrean' => $tanggal,
                    'jenis_layanan' => $jenisLayanan,
                    'nomor_antrean' => Antrean::generateNomorAntrean($poliId, $tanggal, $prefix),
                    'status' => Antrean::STATUS_MENUNGGU,
                ]);

                if (!$antrean->save()) {
                    throw new \Exception('Gagal membuat nomor antrean: ' . json_encode($antrean->errors));
                }

                if ($reservasi) {
                    $reservasi->status = Reservasi::STATUS_CHECKED_IN;
                    $reservasi->save(false);
                }

                $transaction->commit();
                Yii::$app->session->setFlash(
                    'success',
                    "Pasien NIK {$pasien->nik} terdaftar. No. Antrean: {$antrean->nomor_antrean}"
                );
                return $this->redirect(['kelola-antrean', 'tanggal' => $tanggal]);
            } catch (\Throwable $e) {
                $transaction->rollBack();
                Yii::$app->session->setFlash('error', $e->getMessage());
            }
        }

        return $this->render('daftarkan-pasien', [
            'pasien' => new Pasien([
                'id_pengguna' => null,
                'no_telp' => $reservasi->no_hp ?? null,
            ]),
            'reservasi' => $reservasi,
        ]);
    }

    /**
     * 3. Kelola antrean harian
     */
    public function actionKelolaAntrean(?string $tanggal = null, ?int $poli_id = null)
    {
        $tanggal = $tanggal ?: date('Y-m-d');
        $query = Antrean::find()
            ->where(['tanggal_antrean' => $tanggal])
            ->orderBy(['id' => SORT_ASC]);

        if ($poli_id) {
            $query->andWhere(['poli_id' => $poli_id]);
        }

        return $this->render('kelola-antrean', [
            'antreans' => $query->all(),
            'tanggal' => $tanggal,
            'poli_id' => $poli_id,
        ]);
    }

    /**
     * Ubah status antrean: panggil, lewati, atau batalkan
     */
    public function actionUbahStatusAntrean(int $id, string $aksi)
    {
        Yii::$app->request->isPost || throw new BadRequestHttpException('Metode harus POST.');

        $antrean = Antrean::findOne($id);
        if (!$antrean) {
            throw new NotFoundHttpException('Data antrean tidak ditemukan.');
        }

        $statusBaru = match ($aksi) {
            'panggil' => Antrean::STATUS_DIPANGGIL,
            'lewati' => Antrean::STATUS_TERLEWAT,
            'batal' => Antrean::STATUS_BATAL,
            default => throw new BadRequestHttpException('Aksi antrean tidak valid.'),
        };

        $antrean->status = $statusBaru;
        if ($antrean->save(false)) {
            Yii::$app->session->setFlash('success', "Status antrean {$antrean->nomor_antrean} diubah menjadi {$statusBaru}.");
        }

        return $this->redirect(['kelola-antrean', 'tanggal' => $antrean->tanggal_antrean, 'poli_id' => $antrean->poli_id]);
    }
}