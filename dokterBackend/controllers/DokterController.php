<?php

declare(strict_types=1);

namespace dokterBackend\controllers;

use common\models\Dokter;
use common\models\Reservasi;
use common\models\User;
use dokterBackend\models\PemeriksaanForm;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\web\Response;

/**
 * DokterController mengelola konsultasi pasien dan pencatatan hasil pemeriksaan dokter.
 */
class DokterController extends Controller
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
                            return $identity !== null && $identity->role === User::ROLE_DOKTER;
                        },
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'panggil' => ['POST'],
                ],
            ],
        ];
    }

    /**
     * Mengarahkan rute default ke daftar konsultasi pasien.
     */
    public function actionIndex(): Response
    {
        return $this->redirect(['index2']);
    }

    /**
     * Menampilkan daftar konsultasi pasien milik dokter yang sedang login.
     */
    public function actionIndex2(?string $tanggal = null, ?string $q = null, ?string $semua = null): string
    {
        $dokter = $this->findDokterLogin();
        $tampilkanSemua = $semua === '1' || $tanggal === '';
        $tanggalFilter = $tampilkanSemua ? '' : Reservasi::normalizeTanggal($tanggal);
        $search = trim((string) ($q ?? ''));

        $query = Reservasi::find()
            ->alias('r')
            ->joinWith([
                'pasien.user upas',
                'jadwal jd',
                'jadwal.layanan.poli p',
                'rekamMedisUtama rm',
            ])
            ->where(['jd.id_dokter' => $dokter->id_dokter])
            ->orderBy([
                'jd.tanggal' => SORT_DESC,
                'r.nomor_antrian' => SORT_ASC,
                'r.id_reservasi' => SORT_DESC,
            ]);

        if (!$tampilkanSemua && $tanggalFilter !== '') {
            $query->andWhere(['jd.tanggal' => $tanggalFilter]);
        }

        if ($search !== '') {
            $query->andWhere([
                'or',
                ['like', 'r.kode_antrian', $search],
                ['like', 'CAST(r.nik AS CHAR)', $search],
                ['like', 'upas.username', $search],
            ]);
        }

        return $this->render('index2', [
            'data' => $query->all(),
            'dokter' => $dokter,
            'tanggal' => $tanggalFilter,
            'semua' => $tampilkanSemua,
            'q' => $search,
        ]);
    }

    /**
     * Memanggil pasien yang berstatus Menunggu untuk masuk ruang pemeriksaan.
     */
    public function actionPanggil(int $id, ?string $tanggal = null, ?string $semua = null): Response
    {
        $reservasi = $this->findReservasiDokter($id);
        if ($reservasi->status !== Reservasi::STATUS_MENUNGGU) {
            Yii::$app->session->setFlash('error', 'Hanya pasien berstatus Menunggu yang dapat dipanggil periksa.');
        } else {
            $reservasi->status = Reservasi::STATUS_PEMERIKSAAN;
            if (empty($reservasi->waktu_dipanggil)) {
                $reservasi->waktu_dipanggil = date('Y-m-d H:i:s');
            }
            $reservasi->save(false, ['status', 'waktu_dipanggil']);
            Yii::$app->session->setFlash(
                'success',
                'Pasien antrean ' . $reservasi->kode_antrian . ' dipanggil untuk pemeriksaan.'
            );
        }

        return $this->redirect([
            'index2',
            'tanggal' => $semua === '1' ? null : ($tanggal ?: $reservasi->jadwal->tanggal),
            'semua' => $semua === '1' ? '1' : null,
        ]);
    }

    /**
     * Mencatat atau memperbarui hasil pemeriksaan dokter ke rekam medis.
     */
    public function actionPeriksa(int $id): string|Response
    {
        $dokter = $this->findDokterLogin();
        $reservasi = $this->findReservasiDokter($id);

        if (in_array($reservasi->status, [Reservasi::STATUS_BATAL, Reservasi::STATUS_TIDAK_HADIR], true)) {
            Yii::$app->session->setFlash('error', 'Antrean yang dibatalkan atau tidak hadir tidak dapat diperiksa.');
            return $this->redirect(['index2', 'tanggal' => $reservasi->jadwal->tanggal]);
        }

        $model = new PemeriksaanForm();
        $model->loadFromRekamMedis($reservasi->rekamMedisUtama);

        if ($this->request->isPost && $model->load($this->request->post())) {
            if ($model->simpan($reservasi, (int) $dokter->id_dokter)) {
                Yii::$app->session->setFlash(
                    'success',
                    'Hasil pemeriksaan berhasil disimpan ke rekam medis dan antrean ditandai Selesai.'
                );
                return $this->redirect(['index2', 'tanggal' => $reservasi->jadwal->tanggal]);
            }
        }

        return $this->render('periksa', [
            'model' => $model,
            'reservasi' => $reservasi,
        ]);
    }

    /**
     * Menampilkan detail konsultasi dan hasil pemeriksaan pasien.
     */
    public function actionView(int $id): string
    {
        return $this->render('view', [
            'model' => $this->findReservasiDokter($id),
        ]);
    }

    /**
     * Mengambil profil dokter untuk akun yang sedang login.
     *
     * @throws ForbiddenHttpException jika akun belum memiliki profil dokter
     */
    private function findDokterLogin(): Dokter
    {
        $dokter = Dokter::findOne(['id_user' => Yii::$app->user->id]);
        if ($dokter === null) {
            throw new ForbiddenHttpException('Akun Anda belum terhubung dengan profil dokter.');
        }

        return $dokter;
    }

    /**
     * Mencari reservasi dan memastikan reservasi berada pada jadwal dokter yang login.
     *
     * @throws NotFoundHttpException|ForbiddenHttpException
     */
    private function findReservasiDokter(int $id): Reservasi
    {
        $dokter = $this->findDokterLogin();
        $reservasi = Reservasi::find()
            ->with(['pasien.user', 'jadwal.dokter.user', 'jadwal.layanan.poli', 'rekamMedisUtama'])
            ->where(['id_reservasi' => $id])
            ->one();

        if ($reservasi === null) {
            throw new NotFoundHttpException('Data konsultasi pasien tidak ditemukan.');
        }

        if ((int) ($reservasi->jadwal->id_dokter ?? 0) !== (int) $dokter->id_dokter) {
            throw new ForbiddenHttpException('Akses ditolak: pasien ini tidak berada di jadwal konsultasi Anda.');
        }

        return $reservasi;
    }
}
