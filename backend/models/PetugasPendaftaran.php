<?php

namespace backend\controllers;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\BadRequestHttpException;
use yii\web\ForbiddenHttpException;
use backend\models\PetugasPendaftaran;
use backend\models\Pasien;
use backend\models\Reservasi;

class PendaftaranController extends Controller
{
    /**
     * Mengambil data PetugasPendaftaran berdasarkan pengguna yang sedang login.
     * Ubah $wajibTerdaftar menjadi true jika hanya akun di tabel petugas_pendaftaran yang boleh akses.
     */
    protected function getPetugasLogin(bool $wajibTerdaftar = false): ?PetugasPendaftaran
    {
        if (Yii::$app->user->isGuest) {
            if ($wajibTerdaftar) {
                throw new ForbiddenHttpException('Silakan login terlebih dahulu.');
            }
            return null;
        }

        $petugas = PetugasPendaftaran::findOne(['id_pengguna' => Yii::$app->user->id]);

        if ($wajibTerdaftar && !$petugas) {
            throw new ForbiddenHttpException('Akun Anda tidak terdaftar sebagai Petugas Pendaftaran.');
        }

        return $petugas;
    }

    protected function resolveDibuatOleh(?PetugasPendaftaran $petugas): ?int
    {
        if ($petugas && $petugas->id_pengguna !== null) {
            return (int) $petugas->id_pengguna;
        }

        return Yii::$app->user->isGuest ? null : (int) Yii::$app->user->id;
    }

    protected function isiTimestampReservasi(Reservasi $reservasi, bool $isNew): void
    {
        $now = date('Y-m-d H:i:s');
        if ($isNew && empty($reservasi->dibuat_pada)) {
            $reservasi->dibuat_pada = $now;
        }
        $reservasi->diubah_pada = $now;
    }

    /**
     * 1. Reservasi dokter untuk pasien tanpa akun
     */
    public function actionBuatReservasi()
    {
        $petugas = $this->getPetugasLogin(false);
        $pasien = new Pasien(['id_pengguna' => null]);
        $reservasi = new Reservasi([
            'jenis_pendaftaran' => Reservasi::JENIS_PENDAFTARAN_ONLINE,
            'status' => Reservasi::STATUS_TERJADWAL,
        ]);

        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post();
            $transaction = Yii::$app->db->beginTransaction();

            try {
                $nik = $post['Pasien']['nik'] ?? ($post['Reservasi']['nik'] ?? null);
                $pasien = $nik ? (Pasien::findOne(['nik' => $nik]) ?: new Pasien(['id_pengguna' => null])) : new Pasien(['id_pengguna' => null]);

                if ($pasien->isNewRecord) {
                    $pasien->id_pengguna = null;
                }

                if (!$pasien->load($post) || !$pasien->save()) {
                    throw new \RuntimeException('Gagal menyimpan data pasien: ' . json_encode($pasien->errors));
                }

                $reservasi->load($post);
                $reservasi->nik = $pasien->nik;
                $reservasi->jenis_pendaftaran = Reservasi::JENIS_PENDAFTARAN_ONLINE;
                $reservasi->status = Reservasi::STATUS_TERJADWAL;
                $reservasi->dibuat_oleh = $this->resolveDibuatOleh($petugas);

                if (empty($reservasi->nomor_antrian)) {
                    $reservasi->nomor_antrian = $this->generateNomorAntrian((int) $reservasi->id_jadwal);
                }
                if (empty($reservasi->kode_antrian)) {
                    $reservasi->kode_antrian = 'RSV-' . $reservasi->id_jadwal . '-' . $reservasi->nomor_antrian;
                }

                $this->isiTimestampReservasi($reservasi, true);

                if (!$reservasi->save()) {
                    throw new \RuntimeException('Gagal membuat reservasi: ' . json_encode($reservasi->errors));
                }

                $transaction->commit();
                Yii::$app->session->setFlash(
                    'success',
                    "Reservasi berhasil. Kode antrian: {$reservasi->kode_antrian} (No. {$reservasi->nomor_antrian})"
                );
                return $this->redirect(['kelola-antrean']);
            } catch (\Throwable $e) {
                $transaction->rollBack();
                Yii::$app->session->setFlash('error', $e->getMessage());
            }
        }

        return $this->render('buat-reservasi', [
            'pasien' => $pasien,
            'reservasi' => $reservasi,
            'petugas' => $petugas,
        ]);
    }

    /**
     * 2. Daftarkan pasien (walk-in baru/lama atau check-in reservasi yang sudah ada)
     */
    public function actionDaftarkanPasien(?string $kodeAntrian = null)
    {
        $petugas = $this->getPetugasLogin(false);
        $reservasi = null;

        if ($kodeAntrian !== null && $kodeAntrian !== '') {
            $reservasi = Reservasi::findOne(['kode_antrian' => $kodeAntrian]);
            if (!$reservasi) {
                throw new NotFoundHttpException('Kode antrian tidak ditemukan.');
            }
        }

        $pasien = $reservasi
            ? (Pasien::findOne(['nik' => $reservasi->nik]) ?: new Pasien(['id_pengguna' => null]))
            : new Pasien(['id_pengguna' => null]);

        $isNewReservasi = false;
        if (!$reservasi) {
            $isNewReservasi = true;
            $reservasi = new Reservasi([
                'jenis_pendaftaran' => Reservasi::JENIS_PENDAFTARAN_WALK_IN,
                'status' => Reservasi::STATUS_MENUNGGU,
            ]);
        }

        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post();
            $transaction = Yii::$app->db->beginTransaction();

            try {
                $nik = $post['Pasien']['nik'] ?? ($post['Reservasi']['nik'] ?? $reservasi->nik ?? null);
                $pasien = $nik ? (Pasien::findOne(['nik' => $nik]) ?: new Pasien(['id_pengguna' => null])) : new Pasien(['id_pengguna' => null]);

                if ($pasien->isNewRecord) {
                    $pasien->id_pengguna = null;
                }

                if (!$pasien->load($post) || !$pasien->save()) {
                    throw new \RuntimeException('Gagal menyimpan data pasien: ' . json_encode($pasien->errors));
                }

                $reservasi->load($post);
                $reservasi->nik = $pasien->nik;
                $reservasi->status = Reservasi::STATUS_MENUNGGU;
                $reservasi->waktu_check_in = $reservasi->waktu_check_in ?: date('Y-m-d H:i:s');

                if ($reservasi->dibuat_oleh === null) {
                    $reservasi->dibuat_oleh = $this->resolveDibuatOleh($petugas);
                }

                if (empty($reservasi->nomor_antrian)) {
                    $reservasi->nomor_antrian = $this->generateNomorAntrian((int) $reservasi->id_jadwal);
                }
                if (empty($reservasi->kode_antrian)) {
                    $prefix = $reservasi->jenis_pendaftaran === Reservasi::JENIS_PENDAFTARAN_WALK_IN ? 'WI' : 'RSV';
                    $reservasi->kode_antrian = $prefix . '-' . date('ymd') . '-' . $reservasi->nomor_antrian;
                }

                $this->isiTimestampReservasi($reservasi, $isNewReservasi);

                if (!$reservasi->save()) {
                    throw new \RuntimeException('Gagal mendaftarkan kunjungan/antrean: ' . json_encode($reservasi->errors));
                }

                $transaction->commit();
                Yii::$app->session->setFlash(
                    'success',
                    "Pasien NIK {$pasien->nik} terdaftar. Antrian: {$reservasi->kode_antrian} (No. {$reservasi->nomor_antrian})"
                );
                return $this->redirect(['kelola-antrean']);
            } catch (\Throwable $e) {
                $transaction->rollBack();
                Yii::$app->session->setFlash('error', $e->getMessage());
            }
        }

        return $this->render('daftarkan-pasien', [
            'pasien' => $pasien,
            'reservasi' => $reservasi,
            'petugas' => $petugas,
        ]);
    }

    /**
     * 3. Kelola antrean harian
     */
    public function actionKelolaAntrean(?string $tanggal = null, ?int $id_jadwal = null)
    {
        $petugas = $this->getPetugasLogin(false);
        $tanggal = $tanggal ?: date('Y-m-d');

        $query = Reservasi::find()
            ->where(['between', 'dibuat_pada', $tanggal . ' 00:00:00', $tanggal . ' 23:59:59'])
            ->orderBy(['nomor_antrian' => SORT_ASC]);

        if ($id_jadwal) {
            $query->andWhere(['id_jadwal' => $id_jadwal]);
        }

        return $this->render('kelola-antrean', [
            'antreans' => $query->all(),
            'tanggal' => $tanggal,
            'id_jadwal' => $id_jadwal,
            'petugas' => $petugas,
        ]);
    }

    /**
     * Ubah status antrean: panggil (pemeriksaan), selesai, batal, atau tidak_hadir
     */
    public function actionUbahStatusAntrean(int $id, string $aksi, ?string $tanggal = null)
    {
        $this->getPetugasLogin(false);

        if (!Yii::$app->request->isPost) {
            throw new BadRequestHttpException('Metode harus POST.');
        }

        $reservasi = Reservasi::findOne($id);
        if (!$reservasi) {
            throw new NotFoundHttpException('Data reservasi/antrean tidak ditemukan.');
        }

        $now = date('Y-m-d H:i:s');

        switch ($aksi) {
            case 'panggil':
                $reservasi->status = Reservasi::STATUS_PEMERIKSAAN;
                $reservasi->waktu_dipanggil = $reservasi->waktu_dipanggil ?: $now;
                break;
            case 'selesai':
                $reservasi->status = Reservasi::STATUS_SELESAI;
                $reservasi->waktu_selesai = $now;
                break;
            case 'batal':
                $reservasi->status = Reservasi::STATUS_BATAL;
                break;
            case 'tidak_hadir':
                $reservasi->status = Reservasi::STATUS_TIDAK_HADIR;
                break;
            default:
                throw new BadRequestHttpException('Aksi antrean tidak valid.');
        }

        $this->isiTimestampReservasi($reservasi, false);

        if ($reservasi->save(false)) {
            Yii::$app->session->setFlash(
                'success',
                "Antrian {$reservasi->kode_antrian} diubah menjadi '{$reservasi->status}'."
            );
        }

        return $this->redirect([
            'kelola-antrean',
            'tanggal' => $tanggal ?: date('Y-m-d'),
            'id_jadwal' => $reservasi->id_jadwal,
        ]);
    }

    private function generateNomorAntrian(int $idJadwal): int
    {
        $maxNo = (int) Reservasi::find()
            ->where(['id_jadwal' => $idJadwal])
            ->andWhere(['between', 'dibuat_pada', date('Y-m-d 00:00:00'), date('Y-m-d 23:59:59')])
            ->max('nomor_antrian');

        return $maxNo + 1;
    }
}