<?php

declare(strict_types=1);

namespace backend\controllers;

use common\models\Pengguna;
use common\models\TiketCs;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

/**
 * TiketCsController mengelola kotak masuk tiket Customer Service Y.A.I KLINIK.
 */
class TiketCsController extends Controller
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
                    'balas' => ['POST'],
                ],
            ],
        ];
    }

    /**
     * Mengarahkan rute default ke daftar tiket customer service.
     */
    public function actionIndex(): Response
    {
        return $this->redirect(['index2']);
    }

    /**
     * Menampilkan kotak masuk tiket Customer Service.
     */
    public function actionIndex2(?string $status = null): string
    {
        $query = TiketCs::find()->orderBy(['id' => SORT_DESC]);

        if ($status !== null && $status !== '' && array_key_exists($status, TiketCs::statusList())) {
            $query->andWhere(['status' => $status]);
        }

        $data = $query->all();

        return $this->render('index2', [
            'data' => $data,
            'selectedStatus' => $status ?? '',
        ]);
    }

    /**
     * Menampilkan detail tiket dan form balas oleh Admin Klinik.
     */
    public function actionView(int $id): string|Response
    {
        $model = $this->findModel($id);

        if ($this->request->isPost && $model->load($this->request->post())) {
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Balasan dan status tiket CS berhasil diperbarui.');
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('view', [
            'model' => $model,
        ]);
    }

    /**
     * Menyimpan balasan cepat dan menandai tiket sebagai Selesai (atau status pilihan).
     */
    public function actionBalas(int $id): Response
    {
        $model = $this->findModel($id);
        $balasan = trim((string) $this->request->post('balasan', ''));
        $status = (string) $this->request->post('status', TiketCs::STATUS_SELESAI);

        if (!array_key_exists($status, TiketCs::statusList())) {
            $status = TiketCs::STATUS_SELESAI;
        }

        $model->balasan = $balasan;
        $model->status = $status;

        if ($model->save()) {
            Yii::$app->session->setFlash('success', 'Balasan CS tersimpan dan tiket ditandai ' . $model->status . '.');
        } else {
            Yii::$app->session->setFlash('error', 'Gagal memperbarui tiket CS.');
        }

        return $this->redirect(['index2']);
    }

    /**
     * Menghapus tiket Customer Service.
     */
    public function actionDelete(int $id): Response
    {
        $this->findModel($id)->delete();
        Yii::$app->session->setFlash('success', 'Tiket Customer Service berhasil dihapus.');

        return $this->redirect(['index2']);
    }

    /**
     * Mencari model TiketCs berdasarkan ID.
     *
     * @throws NotFoundHttpException jika data tidak ditemukan
     */
    protected function findModel(int $id): TiketCs
    {
        if (($model = TiketCs::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('Tiket Customer Service tidak ditemukan.');
    }
}
