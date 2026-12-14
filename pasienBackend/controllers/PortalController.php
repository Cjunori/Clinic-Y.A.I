<?php

declare(strict_types=1);

namespace PasienBackend\controllers;

use common\models\JadwalDokter;
use common\models\Pasien;
use common\models\Reservasi;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\web\Response;

/**
 * PortalController mengelola Portal Pasien: Antrean & Reservasi serta Riwayat Pemeriksaan.
 */
class PortalController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'batalkan' => ['post'],
                ],
            ],
        ];
    }

    /**
     * Mengarahkan rute default portal ke Antrean dan Reservasi.
     */
    public function actionIndex(): Response
    {
        return $this->redirect(['antrean']);
    }

    /**
     * Menampilkan status antrean aktif dan daftar tiket reservasi PasienBackend.
     */
    public function actionAntrean(): string
    {
        $PasienBackend = $this->findPasien();
        $reservations = [];
        $activeQueue = null;

        if ($PasienBackend !== null) {
            $reservations = Reservasi::find()
                ->where(['nik' => $PasienBackend->nik])
                ->with(['jadwal.dokter.user', 'jadwal.layanan.poli', 'rekamMedis'])
                ->orderBy(['id_reservasi' => SORT_DESC])
                ->all();

            foreach ($reservations as $item) {
                $activeStatuses = [
                    Reservasi::STATUS_TERJADWAL,
                    Reservasi::STATUS_MENUNGGU,
                    Reservasi::STATUS_PEMERIKSAAN,
                ];
                if (in_array($item->status, $activeStatuses, true)) {
                    $activeQueue = $item;
                    break;
                }
            }
        }

        return $this->render('antrean', [
            'PasienBackend' => $PasienBackend,
            'activeQueue' => $activeQueue,
            'reservations' => $reservations,
        ]);
    }

    /**
     * Menampilkan riwayat kunjungan dan hasil pemeriksaan dokter milik PasienBackend.
     */
    public function actionRiwayat(): string
    {
        $PasienBackend = $this->findPasien();
        $visits = [];

        if ($PasienBackend !== null) {
            $all = Reservasi::find()
                ->where(['nik' => $PasienBackend->nik])
                ->with(['jadwal.dokter.user', 'jadwal.layanan.poli', 'rekamMedis.dokter.user'])
                ->orderBy(['id_reservasi' => SORT_DESC])
                ->all();

            foreach ($all as $item) {
                if ($item->status === Reservasi::STATUS_SELESAI || $item->rekamMedis !== []) {
                    $visits[] = $item;
                }
            }
        }

        return $this->render('riwayat', [
            'PasienBackend' => $PasienBackend,
            'visits' => $visits,
        ]);
    }

    /**
     * Menampilkan detail satu tiket reservasi milik PasienBackend (TC-07 privacy guard).
     */
    public function actionView(int $id): string
    {
        $model = $this->findOwnedReservasi($id);

        return $this->render('view', [
            'model' => $model,
        ]);
    }

    /**
     * Mengubah jadwal slot praktik pada reservasi PasienBackend yang masih terjadwal/menunggu.
     */
    public function actionUbahJadwal(int $id, ?string $tanggal = null): string|Response
    {
        $model = $this->findOwnedReservasi($id);

        if (!$model->isEditableByPatient()) {
            Yii::$app->session->setFlash('error', 'Hanya reservasi berstatus Terjadwal atau Menunggu yang dapat diubah jadwalnya.');
            return $this->redirect(['antrean']);
        }

        $filterTanggal = ($tanggal !== null && preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal))
            ? $tanggal
            : '';

        if ($this->request->isPost) {
            $targetJadwalId = (int) $this->request->post('id_jadwal', 0);
            $transaction = Yii::$app->db->beginTransaction();
            try {
                $targetJadwal = JadwalDokter::findOne(['id_jadwal' => $targetJadwalId, 'aktif' => 1]);
                if ($targetJadwal === null || $targetJadwal->tanggal < date('Y-m-d')) {
                    throw new \RuntimeException('Jadwal pengganti tidak ditemukan atau sudah lewat.');
                }

                $occupied = (int) Reservasi::find()
                    ->where(['id_jadwal' => $targetJadwal->id_jadwal])
                    ->andWhere(['not in', 'status', [Reservasi::STATUS_BATAL, Reservasi::STATUS_TIDAK_HADIR]])
                    ->andWhere(['<>', 'id_reservasi', $model->id_reservasi])
                    ->count();

                if ($occupied >= (int) $targetJadwal->kuota) {
                    throw new \RuntimeException('Jam tujuan sudah penuh. Silakan pilih jam lain.');
                }

                if ((int) $model->id_jadwal !== (int) $targetJadwal->id_jadwal) {
                    $maxNomor = (int) Reservasi::find()
                        ->where(['id_jadwal' => $targetJadwal->id_jadwal])
                        ->max('nomor_antrian');
                    $model->nomor_antrian = $maxNomor + 1;
                    $model->id_jadwal = (int) $targetJadwal->id_jadwal;
                }

                $keluhanBaru = trim((string) $this->request->post('keluhan', ''));
                if ($keluhanBaru !== '') {
                    $model->keluhan = $keluhanBaru;
                }

                if (!$model->save(false, ['id_jadwal', 'nomor_antrian', 'keluhan'])) {
                    throw new \RuntimeException('Gagal memperbarui jadwal reservasi.');
                }

                $transaction->commit();
                Yii::$app->session->setFlash('success', 'Jadwal reservasi berhasil diperbarui.');
                return $this->redirect(['antrean']);
            } catch (\Throwable $e) {
                $transaction->rollBack();
                Yii::$app->session->setFlash('error', $e->getMessage());
            }
        }

        $slotQuery = JadwalDokter::find()
            ->alias('jd')
            ->joinWith(['dokter.user', 'layanan.poli'])
            ->where(['jd.aktif' => 1])
            ->andWhere(['>=', 'jd.tanggal', date('Y-m-d')])
            ->orderBy(['jd.tanggal' => SORT_ASC, 'jd.jam_mulai' => SORT_ASC]);

        if ($filterTanggal !== '') {
            $slotQuery->andWhere(['jd.tanggal' => $filterTanggal]);
        }

        return $this->render('ubah-jadwal', [
            'model' => $model,
            'slots' => $slotQuery->all(),
            'tanggal' => $filterTanggal,
        ]);
    }

    /**
     * Membatalkan reservasi PasienBackend.
     */
    public function actionBatalkan(int $id): Response
    {
        $model = $this->findOwnedReservasi($id);

        if (!$model->isEditableByPatient()) {
            Yii::$app->session->setFlash('error', 'Reservasi ini tidak dapat dibatalkan.');
            return $this->redirect(['antrean']);
        }

        $model->status = Reservasi::STATUS_BATAL;
        if ($model->save(false, ['status'])) {
            Yii::$app->session->setFlash('success', 'Reservasi berhasil dibatalkan.');
        } else {
            Yii::$app->session->setFlash('error', 'Gagal membatalkan reservasi.');
        }

        return $this->redirect(['antrean']);
    }

    /**
     * Melengkapi atau memperbarui profil PasienBackend (NIK, telepon, tanggal lahir, alamat).
     */
    public function actionProfil(): string|Response
    {
        $model = $this->findPasien() ?? new Pasien(['id_user' => Yii::$app->user->id]);
        $isNew = $model->isNewRecord;

        if ($this->request->isPost && $model->load($this->request->post())) {
            $model->id_user = (int) Yii::$app->user->id;
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Profil PasienBackend berhasil disimpan.');
                return $this->redirect(['antrean']);
            }
        }

        return $this->render('profil', [
            'model' => $model,
            'isNew' => $isNew,
        ]);
    }

    private function findPasien(): ?Pasien
    {
        return Pasien::findOne(['id_user' => Yii::$app->user->id]);
    }

    private function findOwnedReservasi(int $id): Reservasi
    {
        $model = Reservasi::find()
            ->with(['jadwal.dokter.user', 'jadwal.layanan.poli', 'PasienBackend.user', 'rekamMedis.dokter.user'])
            ->where(['id_reservasi' => $id])
            ->one();

        if ($model === null) {
            throw new NotFoundHttpException('Reservasi tidak ditemukan.');
        }

        $PasienBackend = $this->findPasien();
        if ($PasienBackend === null || (int) $model->nik !== (int) $PasienBackend->nik) {
            throw new ForbiddenHttpException('Akses ditolak: Anda tidak berhak melihat data PasienBackend lain.');
        }

        return $model;
    }
}
