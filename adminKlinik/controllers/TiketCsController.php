<?php

declare(strict_types=1);

namespace adminKlinik\controllers;

use common\adminKlinikModels\PesanCustomerService;
use common\adminKlinikModels\TiketCs;
use common\adminKlinikModels\User;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

/** Kotak masuk dan tindak lanjut tiket Customer Service. */
class TiketCsController extends Controller
{
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [[
                    'allow' => true,
                    'roles' => ['@'],
                    'matchCallback' => static function (): bool {
                        $identity = Yii::$app->user->identity;
                        return $identity instanceof User && $identity->role === User::ROLE_ADMIN;
                    },
                ]],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => ['delete' => ['POST'], 'balas' => ['POST']],
            ],
        ];
    }

    public function actionIndex(): Response
    {
        return $this->redirect(['index2']);
    }

    public function actionIndex2(?string $status = null): string
    {
        $query = TiketCs::find()
            ->alias('t')
            ->with(['pasien.user', 'pesan.user'])
            ->orderBy(['t.dibuat_pada' => SORT_DESC]);

        if ($status !== null && array_key_exists($status, TiketCs::statusList())) {
            $query->andWhere(['t.status' => $status]);
        }

        return $this->render('index2', [
            'data' => $query->all(),
            'selectedStatus' => $status ?? '',
        ]);
    }

    public function actionView(int $id): string
    {
        return $this->render('view', ['model' => $this->findModel($id)]);
    }

    public function actionBalas(int $id): Response
    {
        $ticket = $this->findModel($id);
        $reply = trim((string) $this->request->post('balasan', ''));
        $status = (string) $this->request->post('status', TiketCs::STATUS_DIPROSES);

        if (!array_key_exists($status, TiketCs::statusList())) {
            $status = TiketCs::STATUS_DIPROSES;
        }

        if ($reply === '') {
            Yii::$app->session->setFlash('error', 'Isi balasan terlebih dahulu.');
            return $this->redirect(['index2']);
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            $message = new PesanCustomerService([
                'id_tiket' => $ticket->id_tiket,
                'id_pengguna' => Yii::$app->user->id,
                'pesan' => $reply,
            ]);
            if (!$message->save()) {
                throw new \RuntimeException('Pesan balasan tidak dapat disimpan.');
            }

            $ticket->status = $status;
            $ticket->ditangani_oleh = Yii::$app->user->id;
            $ticket->waktu_selesai = $status === TiketCs::STATUS_SELESAI ? date('Y-m-d H:i:s') : null;
            if (!$ticket->save(false, ['status', 'ditangani_oleh', 'waktu_selesai', 'diubah_pada'])) {
                throw new \RuntimeException('Status tiket tidak dapat diperbarui.');
            }

            $transaction->commit();
            Yii::$app->session->setFlash('success', 'Balasan tersimpan dan tiket diperbarui.');
        } catch (\Throwable $error) {
            $transaction->rollBack();
            Yii::error($error, __METHOD__);
            Yii::$app->session->setFlash('error', 'Balasan tiket gagal disimpan.');
        }

        return $this->redirect(['index2']);
    }

    public function actionDelete(int $id): Response
    {
        $ticket = $this->findModel($id);
        $transaction = Yii::$app->db->beginTransaction();
        try {
            PesanCustomerService::deleteAll(['id_tiket' => $ticket->id_tiket]);
            $ticket->delete();
            $transaction->commit();
            Yii::$app->session->setFlash('success', 'Tiket Customer Service berhasil dihapus.');
        } catch (\Throwable $error) {
            $transaction->rollBack();
            Yii::error($error, __METHOD__);
            Yii::$app->session->setFlash('error', 'Tiket tidak dapat dihapus.');
        }

        return $this->redirect(['index2']);
    }

    private function findModel(int $id): TiketCs
    {
        $model = TiketCs::findOne(['id_tiket' => $id]);
        if ($model !== null) {
            return $model;
        }

        throw new NotFoundHttpException('Tiket Customer Service tidak ditemukan.');
    }
}