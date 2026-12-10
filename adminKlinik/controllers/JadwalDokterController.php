<?php

declare(strict_types=1);

namespace adminKlinik\controllers;

use common\adminKlinikModels\Dokter;
use common\adminKlinikModels\JadwalDokter;
use common\adminKlinikModels\Layanan;
use common\adminKlinikModels\User;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

/** Kelola jadwal praktik berdasarkan tanggal, dokter, dan layanan. */
class JadwalDokterController extends Controller
{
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
                        return $identity !== null && $identity->role === User::ROLE_ADMIN;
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

    public function actionIndex(): Response
    {
        return $this->redirect(['index2']);
    }

    public function actionIndex2(?string $tanggal = null, ?string $dokter_id = null): string
    {
        $tanggal = $this->normalizeDate($tanggal);
        $query = JadwalDokter::find()
            ->alias('jd')
            ->joinWith(['dokter.user', 'layanan.poli'])
            ->where(['jd.tanggal' => $tanggal])
            ->orderBy(['jd.jam_mulai' => SORT_ASC]);

        if ($dokter_id !== null && $dokter_id !== '') {
            $query->andWhere(['jd.id_dokter' => (int) $dokter_id]);
        }

        return $this->render('index2', [
            'data' => $query->all(),
            'dokterList' => $this->getDokterList(),
            'tanggal' => $tanggal,
            'selectedDokterId' => $dokter_id ?? '',
        ]);
    }

    public function actionLihat(?string $tanggal = null, ?string $dokter_id = null): string
    {
        $tanggal = $this->normalizeDate($tanggal);
        $query = JadwalDokter::find()
            ->alias('jd')
            ->joinWith(['dokter.user', 'layanan.poli'])
            ->where(['jd.tanggal' => $tanggal, 'jd.aktif' => 1])
            ->orderBy(['jd.jam_mulai' => SORT_ASC]);

        if ($dokter_id !== null && $dokter_id !== '') {
            $query->andWhere(['jd.id_dokter' => (int) $dokter_id]);
        }

        return $this->render('lihat', [
            'data' => $query->all(),
            'tanggal' => $tanggal,
            'dokterList' => $this->getDokterList(),
            'selectedDokterId' => $dokter_id ?? '',
        ]);
    }

    public function actionCreate(): string|Response
    {
        $model = new JadwalDokter();
        $model->aktif = 1;
        if ($model->load($this->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Jadwal dokter berhasil ditambahkan.');
            return $this->redirect(['index2', 'tanggal' => $model->tanggal]);
        }

        return $this->render('create', [
            'model' => $model,
            'dokterItems' => $this->getDokterItems(),
            'layananItems' => $this->getLayananItems(),
        ]);
    }

    public function actionUpdate(int $id): string|Response
    {
        $model = $this->findModel($id);
        if ($model->load($this->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Jadwal dokter berhasil diperbarui.');
            return $this->redirect(['index2', 'tanggal' => $model->tanggal]);
        }

        return $this->render('update', [
            'model' => $model,
            'dokterItems' => $this->getDokterItems(),
            'layananItems' => $this->getLayananItems(),
        ]);
    }

    public function actionView(int $id): string
    {
        return $this->render('view', ['model' => $this->findModel($id)]);
    }

    public function actionToggleAktif(int $id): Response
    {
        $model = $this->findModel($id);
        $model->aktif = (int) !$model->aktif;
        $model->save(false, ['aktif']);
        Yii::$app->session->setFlash('success', 'Status jadwal berhasil diperbarui.');

        return $this->redirect(['index2', 'tanggal' => $model->tanggal]);
    }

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

    private function findModel(int $id): JadwalDokter
    {
        $model = JadwalDokter::findOne(['id_jadwal' => $id]);
        if ($model === null) {
            throw new NotFoundHttpException('Jadwal dokter tidak ditemukan.');
        }

        return $model;
    }

    private function normalizeDate(?string $tanggal): string
    {
        if ($tanggal === null || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
            return date('Y-m-d');
        }

        $date = \DateTimeImmutable::createFromFormat('!Y-m-d', $tanggal);
        return $date !== false && $date->format('Y-m-d') === $tanggal ? $tanggal : date('Y-m-d');
    }

    private function getDokterList(): array
    {
        return Dokter::find()->joinWith('user')->orderBy(['user.username' => SORT_ASC])->all();
    }

    private function getDokterItems(): array
    {
        return ArrayHelper::map($this->getDokterList(), 'id_dokter', 'labelLengkap');
    }

    private function getLayananItems(): array
    {
        return ArrayHelper::map(
            Layanan::find()->alias('l')->joinWith('poli')->where(['l.aktif' => 1])->orderBy(['poli.nama_poli' => SORT_ASC])->all(),
            'id_layanan',
            static fn (Layanan $item): string => ($item->poli->nama_poli ?? 'Poli') . ' — ' . $item->nama_layanan,
        );
    }
}
