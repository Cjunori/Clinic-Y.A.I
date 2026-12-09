<?php

declare(strict_types=1);

namespace backend\controllers;

use common\models\Dokter;
use common\models\JadwalDokter;
use common\models\Pengguna;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

/**
 * JadwalDokterController mengelola kelola jadwal dan lihat jadwal dokter klinik.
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
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                        'matchCallback' => static function (): bool {
                            /** @var Pengguna|null $identity */
                            $identity = Yii::$app->user->identity;
                            return $identity !== null && $identity->peran === Pengguna::ROLE_ADMIN;
                        },
                    ],
                ],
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
     * Mengarahkan rute default ke halaman kelola jadwal.
     */
    public function actionIndex(): Response
    {
        return $this->redirect(['index2']);
    }

    /**
     * Halaman Kelola Jadwal Dokter (CRUD + aktif/nonaktif slot).
     */
    public function actionIndex2(?string $dokter_id = null, ?string $hari = null): string
    {
        $query = JadwalDokter::find()
            ->joinWith(['dokter.pengguna'])
            ->orderBy([
                'jadwal_dokter.hari' => SORT_ASC,
                'jadwal_dokter.dokter_id' => SORT_ASC,
                'jadwal_dokter.jam_slot' => SORT_ASC,
            ]);

        if ($dokter_id !== null && $dokter_id !== '') {
            $query->andWhere(['jadwal_dokter.dokter_id' => (int) $dokter_id]);
        }
        if ($hari !== null && $hari !== '') {
            $query->andWhere(['jadwal_dokter.hari' => (int) $hari]);
        }

        $data = $query->all();
        $dokterList = Dokter::find()->joinWith('pengguna')->orderBy(['pengguna.nama' => SORT_ASC])->all();

        return $this->render('index2', [
            'data' => $data,
            'dokterList' => $dokterList,
            'selectedDokterId' => $dokter_id ?? '',
            'selectedHari' => $hari ?? '',
        ]);
    }

    /**
     * Halaman Lihat Jadwal Dokter beserta sisa kuota pada tanggal terpilih.
     */
    public function actionLihat(?string $tanggal = null, ?string $dokter_id = null): string
    {
        $tanggal = ($tanggal !== null && preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal))
            ? $tanggal
            : date('Y-m-d');

        $hari = (int) date('w', strtotime($tanggal));

        $query = JadwalDokter::find()
            ->joinWith(['dokter.pengguna'])
            ->where(['jadwal_dokter.hari' => $hari])
            ->orderBy([
                'jadwal_dokter.dokter_id' => SORT_ASC,
                'jadwal_dokter.jam_slot' => SORT_ASC,
            ]);

        if ($dokter_id !== null && $dokter_id !== '') {
            $query->andWhere(['jadwal_dokter.dokter_id' => (int) $dokter_id]);
        }

        $data = $query->all();
        $dokterList = Dokter::find()->joinWith('pengguna')->orderBy(['pengguna.nama' => SORT_ASC])->all();

        return $this->render('lihat', [
            'data' => $data,
            'tanggal' => $tanggal,
            'hari' => $hari,
            'namaHari' => JadwalDokter::HARI_LIST[$hari] ?? '-',
            'dokterList' => $dokterList,
            'selectedDokterId' => $dokter_id ?? '',
        ]);
    }

    /**
     * Menampilkan detail satu jadwal praktik dokter.
     */
    public function actionView(int $id): string
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Menambahkan jadwal praktik dokter baru.
     */
    public function actionCreate(): string|Response
    {
        $model = new JadwalDokter();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                Yii::$app->session->setFlash('success', 'Jadwal praktik dokter berhasil ditambahkan.');
                return $this->redirect(['view', 'id' => $model->id]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Memperbarui data jadwal praktik dokter.
     */
    public function actionUpdate(int $id): string|Response
    {
        $model = $this->findModel($id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Jadwal praktik dokter berhasil diperbarui.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Mengaktifkan atau menonaktifkan slot jadwal praktik dokter.
     */
    public function actionToggleAktif(int $id): Response
    {
        $model = $this->findModel($id);
        $model->aktif = $model->aktif ? 0 : 1;
        if ($model->save(false, ['aktif'])) {
            $statusLabel = $model->aktif ? 'diaktifkan' : 'dinonaktifkan';
            Yii::$app->session->setFlash('success', "Slot jadwal berhasil {$statusLabel}.");
        }

        return $this->redirect(['index2']);
    }

    /**
     * Menghapus jadwal praktik dokter.
     */
    public function actionDelete(int $id): Response
    {
        try {
            $this->findModel($id)->delete();
            Yii::$app->session->setFlash('success', 'Jadwal dokter berhasil dihapus.');
        } catch (\yii\db\IntegrityException $e) {
            Yii::$app->session->setFlash('error', 'Jadwal tidak dapat dihapus karena masih memiliki data reservasi terkait.');
        }

        return $this->redirect(['index2']);
    }

    /**
     * Mencari model JadwalDokter berdasarkan primary key.
     *
     * @throws NotFoundHttpException jika data tidak ditemukan
     */
    protected function findModel(int $id): JadwalDokter
    {
        if (($model = JadwalDokter::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('Data jadwal dokter tidak ditemukan.');
    }
}
