<?php

declare(strict_types=1);

namespace petugasbackend\controllers;

use common\models\JadwalDokter;
use common\models\Reservasi;
use common\models\User;
use petugasbackend\models\WalkInForm;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use yii\web\BadRequestHttpException;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

/**
 * AntreanController mengelola loket check-in, pendaftaran walk-in, dan antrean harian.
 */
class AntreanController extends Controller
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
                        'matchCallback' => static function (): bool {
                            /** @var User|null $identity */
                            $identity = Yii::$app->user->identity;
                            return $identity !== null && $identity->role === User::ROLE_PETUGAS;
                        },
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'ubah-status' => ['POST'],
                ],
            ],
        ];
    }

    /**
     * Mengarahkan rute default ke Beranda loket antrean & check-in.
     */
    public function actionIndex(): Response
    {
        return $this->redirect(['/site/index']);
    }

    /**
     * Menampilkan daftar antrean & reservasi sesuai filter tanggal dan pencarian.
     */
    public function actionIndex2(?string $tanggal = null, ?string $q = null, ?string $semua = null): string
    {
        $tampilkanSemua = $semua === '1' || $tanggal === '';
        $tanggalFilter = $tampilkanSemua ? '' : Reservasi::normalizeTanggal($tanggal);
        $search = trim((string) ($q ?? ''));

        return $this->render('index2', [
            'data' => Reservasi::cariUntukLoket($tanggalFilter, $tampilkanSemua, $search),
            'tanggal' => $tanggalFilter,
            'semua' => $tampilkanSemua,
            'q' => $search,
        ]);
    }

    /**
     * Pendaftaran pasien Walk-In & check-in otomatis sesuai y.a.i-klinik.
     */
    public function actionWalkIn(?string $tanggal = null): string|Response
    {
        $tanggalFilter = $tanggal === '' ? '' : ($tanggal !== null ? Reservasi::normalizeTanggal($tanggal) : '');

        $model = new WalkInForm();
        $jadwalItems = $this->getJadwalTersediaItems($tanggalFilter);

        if ($this->request->isPost && $model->load($this->request->post())) {
            $reservasi = $model->simpanWalkIn((int) Yii::$app->user->id);
            if ($reservasi !== null) {
                Yii::$app->session->setFlash(
                    'success',
                    "Pasien walk-in berhasil didaftarkan dengan kode antrean {$reservasi->kode_antrian}."
                );
                return $this->redirect(['/site/index', 'tanggal' => $reservasi->jadwal->tanggal]);
            }
        }

        return $this->render('walk-in', [
            'model' => $model,
            'jadwalItems' => $jadwalItems,
            'tanggal' => $tanggalFilter,
        ]);
    }

    /**
     * Memperbarui status antrean (Check-In, Panggil, Selesai, Batal, Tidak Hadir).
     */
    public function actionUbahStatus(int $id, string $status, ?string $tanggal = null, ?string $semua = null): Response
    {
        $allowed = [
            Reservasi::STATUS_MENUNGGU,
            Reservasi::STATUS_PEMERIKSAAN,
            Reservasi::STATUS_SELESAI,
            Reservasi::STATUS_BATAL,
            Reservasi::STATUS_TIDAK_HADIR,
        ];

        if (!in_array($status, $allowed, true)) {
            throw new BadRequestHttpException('Status antrean tidak valid.');
        }

        $model = $this->findModel($id);
        $now = date('Y-m-d H:i:s');

        $model->status = $status;
        if ($status === Reservasi::STATUS_MENUNGGU && empty($model->waktu_check_in)) {
            $model->waktu_check_in = $now;
        } elseif ($status === Reservasi::STATUS_PEMERIKSAAN && empty($model->waktu_dipanggil)) {
            $model->waktu_dipanggil = $now;
        } elseif ($status === Reservasi::STATUS_SELESAI) {
            $model->waktu_selesai = $now;
        }

        if ($model->save(false, ['status', 'waktu_check_in', 'waktu_dipanggil', 'waktu_selesai'])) {
            Yii::$app->session->setFlash(
                'success',
                'Status antrean ' . $model->kode_antrian . ' diperbarui menjadi "' . $model->getStatusLabel() . '".'
            );
        } else {
            Yii::$app->session->setFlash('error', 'Gagal memperbarui status antrean.');
        }

        return $this->redirect([
            '/site/index',
            'tanggal' => $semua === '1' ? null : ($tanggal ?: $model->jadwal->tanggal),
            'semua' => $semua === '1' ? '1' : null,
        ]);
    }

    /**
     * Menampilkan detail antrean/reservasi.
     */
    public function actionView(int $id): string
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Mencari model Reservasi berdasarkan primary key `id_reservasi`.
     *
     * @throws NotFoundHttpException jika data tidak ditemukan
     */
    protected function findModel(int $id): Reservasi
    {
        $model = Reservasi::find()
            ->with(['pasien.user', 'jadwal.dokter.user', 'jadwal.layanan.poli', 'dibuatOleh']) // Memuat relasi terkait untuk menghindari N+1 query
            ->where(['id_reservasi' => $id])
            ->one();

        if ($model !== null) {
            return $model;
        }

        throw new NotFoundHttpException('Data reservasi/antrean tidak ditemukan.');
    }

    /**
     * Daftar jadwal aktif beserta info sisa kuota untuk dropdown walk-in.
     *
     * @return array<int, string>
     */
    private function getJadwalTersediaItems(string $tanggalFilter): array
    {
        $query = JadwalDokter::find()
            ->alias('jd')
            ->joinWith(['dokter.user', 'layanan.poli'])
            ->where(['jd.aktif' => 1])
            ->orderBy(['jd.tanggal' => SORT_ASC, 'jd.jam_mulai' => SORT_ASC]);

        if ($tanggalFilter !== '') {
            $query->andWhere(['jd.tanggal' => $tanggalFilter]);
        } else {
            $query->andWhere(['>=', 'jd.tanggal', date('Y-m-d')]);
        }

        $list = $query->all();
        if ($list === [] && $tanggalFilter === '') {
            $list = JadwalDokter::find()
                ->alias('jd')
                ->joinWith(['dokter.user', 'layanan.poli'])
                ->where(['jd.aktif' => 1])
                ->orderBy(['jd.tanggal' => SORT_DESC, 'jd.jam_mulai' => SORT_ASC])
                ->all();
        }

        $result = [];
        foreach ($list as $jadwal) {
            $sisa = $jadwal->getSisaKuota();
            if ($sisa <= 0) {
                continue;
            }
            $dokterNama = $jadwal->dokter->user->username ?? ('Dokter #' . $jadwal->id_dokter);
            $poliNama = $jadwal->layanan->poli->nama_poli ?? 'Poli';
            $jam = substr($jadwal->jam_mulai, 0, 5) . '–' . substr($jadwal->jam_selesai, 0, 5);
            $result[(int) $jadwal->id_jadwal] = "{$dokterNama} · {$poliNama} · {$jadwal->tanggal} ({$jam}) — Sisa {$sisa} slot";
        }

        return ArrayHelper::toArray($result);
    }
}
