<?php

declare(strict_types=1);

namespace dokterBackend\controllers;

use common\models\Dokter;
use common\models\JadwalDokter;
use common\models\Layanan;
use common\models\Reservasi;
use common\models\User;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\web\Response;

/**
 * Kelola jadwal praktik pribadi dokter yang sedang login.
 */
class JadwalDokterController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors(): array
    {
        return array_merge(parent::behaviors(), [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [[
                    'allow' => true,
                    'roles' => ['@'],
                    'matchCallback' => static function (): bool {
                        $identity = Yii::$app->user->identity;
                        return $identity !== null && $identity->role === User::ROLE_DOKTER;
                    },
                ]],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                    'toggle-aktif' => ['POST'],
                ],
            ],
        ]);
    }

    /**
     * Mengarahkan rute default ke daftar jadwal praktik dokter.
     */
    public function actionIndex(): Response
    {
        return $this->redirect(['index2']);
    }

    /**
     * Menampilkan daftar jadwal praktik milik dokter yang sedang login.
     */
    public function actionIndex2(?string $tanggal = null, ?string $semua = null): string
    {
        $dokter = $this->findDokterLogin();
        $tampilkanSemua = $semua === '1' || $tanggal === null || $tanggal === '';
        $tanggalFilter = $tampilkanSemua ? '' : Reservasi::normalizeTanggal($tanggal);

        $query = JadwalDokter::find()
            ->alias('jd')
            ->joinWith(['dokter.user', 'layanan.poli'])
            ->where(['jd.id_dokter' => $dokter->id_dokter])
            ->orderBy(['jd.tanggal' => SORT_DESC, 'jd.jam_mulai' => SORT_ASC]);

        if (!$tampilkanSemua && $tanggalFilter !== '') {
            $query->andWhere(['jd.tanggal' => $tanggalFilter]);
        }

        return $this->render('index2', [
            'data' => $query->all(),
            'dokter' => $dokter,
            'tanggal' => $tanggalFilter,
            'semua' => $tampilkanSemua,
        ]);
    }

    /**
     * Menampilkan jadwal praktik aktif milik dokter yang sedang login.
     */
    public function actionLihat(?string $tanggal = null): string
    {
        $dokter = $this->findDokterLogin();
        $tanggalFilter = Reservasi::normalizeTanggal($tanggal);
        $query = JadwalDokter::find()
            ->alias('jd')
            ->joinWith(['dokter.user', 'layanan.poli'])
            ->where([
                'jd.id_dokter' => $dokter->id_dokter,
                'jd.tanggal' => $tanggalFilter,
                'jd.aktif' => 1,
            ])
            ->orderBy(['jd.jam_mulai' => SORT_ASC]);

        return $this->render('lihat', [
            'data' => $query->all(),
            'dokter' => $dokter,
            'tanggal' => $tanggalFilter,
        ]);
    }

    /**
     * Menambahkan slot jadwal praktik baru untuk dokter yang sedang login.
     */
    public function actionCreate(): string|Response
    {
        $dokter = $this->findDokterLogin();
        $model = new JadwalDokter();
        $model->id_dokter = $dokter->id_dokter;
        $model->aktif = 1;

        if ($model->load($this->request->post())) {
            $model->id_dokter = $dokter->id_dokter;
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Jadwal praktik dokter berhasil ditambahkan.');
                return $this->redirect(['index2', 'tanggal' => $model->tanggal]);
            }
        }

        return $this->render('create', [
            'model' => $model,
            'layananItems' => $this->getLayananItems(),
        ]);
    }

    /**
     * Memperbarui jadwal praktik milik dokter yang sedang login.
     */
    public function actionUpdate(int $id): string|Response
    {
        $model = $this->findModel($id);
        if ($model->load($this->request->post())) {
            $model->id_dokter = $this->findDokterLogin()->id_dokter;
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Jadwal dokter berhasil diperbarui.');
                return $this->redirect(['index2', 'tanggal' => $model->tanggal]);
            }
        }

        return $this->render('update', [
            'model' => $model,
            'layananItems' => $this->getLayananItems(),
        ]);
    }

    /**
     * Menampilkan detail satu jadwal praktik dokter.
     */
    public function actionView(int $id): string
    {
        return $this->render('view', ['model' => $this->findModel($id)]);
    }

    /**
     * Mengaktifkan atau menonaktifkan slot jadwal praktik dokter.
     */
    public function actionToggleAktif(int $id): Response
    {
        $model = $this->findModel($id);
        $model->aktif = (int) !$model->aktif;
        $model->save(false, ['aktif']);
        Yii::$app->session->setFlash('success', 'Status jadwal dokter berhasil diperbarui.');

        return $this->redirect(['index2', 'tanggal' => $model->tanggal]);
    }

    /**
     * Menghapus jadwal praktik dokter jika belum dipakai pada reservasi.
     */
    public function actionDelete(int $id): Response
    {
        $model = $this->findModel($id);
        $tanggal = $model->tanggal;
        try {
            $model->delete();
            Yii::$app->session->setFlash('success', 'Jadwal dokter berhasil dihapus.');
        } catch (\yii\db\IntegrityException $exception) {
            Yii::$app->session->setFlash('error', 'Jadwal tidak dapat dihapus karena sudah dipakai dalam reservasi.');
        }

        return $this->redirect(['index2', 'tanggal' => $tanggal]);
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
     * Mencari jadwal milik dokter yang sedang login.
     *
     * @throws NotFoundHttpException|ForbiddenHttpException
     */
    private function findModel(int $id): JadwalDokter
    {
        $dokter = $this->findDokterLogin();
        $model = JadwalDokter::findOne(['id_jadwal' => $id]);
        if ($model === null) {
            throw new NotFoundHttpException('Jadwal dokter tidak ditemukan.');
        }
        if ((int) $model->id_dokter !== (int) $dokter->id_dokter) {
            throw new ForbiddenHttpException('Anda hanya dapat mengubah jadwal praktik Anda sendiri.');
        }

        return $model;
    }

    /**
     * Daftar layanan aktif untuk dropdown pilihan layanan praktik.
     *
     * @return array<int, string>
     */
    private function getLayananItems(): array
    {
        return ArrayHelper::map(
            Layanan::find()->alias('l')->joinWith('poli')->where(['l.aktif' => 1])->orderBy(['poli.nama_poli' => SORT_ASC])->all(),
            'id_layanan',
            static fn (Layanan $item): string => ($item->poli->nama_poli ?? 'Poli') . ' — ' . $item->nama_layanan,
        );
    }
}
