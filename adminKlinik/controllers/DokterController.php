<?php

declare(strict_types=1);

namespace adminKlinik\controllers;

use common\models\Dokter;
use common\models\User;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

/**
 * DokterController mengelola data dokter klinik oleh Admin Klinik.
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
                            return $identity !== null && $identity->role === User::ROLE_ADMIN;
                        },
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    /**
     * Mengarahkan rute default ke halaman daftar dokter.
     */
    public function actionIndex(): Response
    {
        return $this->redirect(['index2']);
    }

    /**
     * Menampilkan daftar dokter klinik.
     */
    public function actionIndex2(): string
    {
        $data = Dokter::find()
            ->with('user')
            ->orderBy(['id_dokter' => SORT_DESC])
            ->all();

        return $this->render('index2', [
            'data' => $data,
        ]);
    }

    /**
     * Menampilkan detail satu dokter.
     */
    public function actionView(int $id): string
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Menambahkan data dokter baru dengan ID manual dan otomatis membuat akun user dari username dokter.
     */
    public function actionCreate(): string|Response
    {
        $model = new Dokter();

        if ($this->request->isPost && $model->load($this->request->post()) && $model->validate()) {
            $transaction = Yii::$app->db->beginTransaction();
            try {
                $slug = strtolower((string) preg_replace('/[^a-z0-9]+/i', '.', $model->username));
                $slug = trim($slug, '.') ?: 'dokter';

                $user = new User();
                $user->username = $model->username;
                $user->email = $slug . '.' . time() . '@yaiklinik.id';
                $user->role = User::ROLE_DOKTER;
                $user->status = 10;
                $user->auth_key = Yii::$app->security->generateRandomString();
                $user->setPassword('dokter123');
                $user->created_at = time();
                $user->updated_at = time();

                if (!$user->save()) {
                    throw new \RuntimeException('Gagal membuat akun user dokter.');
                }

                $model->id_user = $user->id;
                if (!$model->save(false)) {
                    throw new \RuntimeException('Gagal menyimpan data dokter.');
                }

                $transaction->commit();
                Yii::$app->session->setFlash('success', 'Data dokter berhasil ditambahkan.');
                return $this->redirect(['view', 'id' => $model->id_dokter]);
            } catch (\Throwable $e) {
                $transaction->rollBack();
                Yii::$app->session->setFlash('error', $e->getMessage());
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Memperbarui data dokter.
     */
    public function actionUpdate(int $id): string|Response
    {
        $model = $this->findModel($id);
        $model->username = $model->user->username ?? '';

        if ($this->request->isPost && $model->load($this->request->post()) && $model->validate()) {
            $transaction = Yii::$app->db->beginTransaction();
            try {
                if ($model->user !== null) {
                    $model->user->username = $model->username;
                    $model->user->updated_at = time();
                    if (!$model->user->save(false, ['username', 'updated_at'])) {
                        throw new \RuntimeException('Gagal memperbarui username dokter.');
                    }
                }

                if (!$model->save(false)) {
                    throw new \RuntimeException('Gagal memperbarui data dokter.');
                }

                $transaction->commit();
                Yii::$app->session->setFlash('success', 'Data dokter berhasil diperbarui.');
                return $this->redirect(['view', 'id' => $model->id_dokter]);
            } catch (\Throwable $e) {
                $transaction->rollBack();
                Yii::$app->session->setFlash('error', $e->getMessage());
            }
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Menghapus data dokter.
     */
    public function actionDelete(int $id): Response
    {
        try {
            $this->findModel($id)->delete();
            Yii::$app->session->setFlash('success', 'Data dokter berhasil dihapus.');
        } catch (\yii\db\IntegrityException $e) {
            Yii::$app->session->setFlash('error', 'Data dokter tidak dapat dihapus karena masih memiliki jadwal praktik terkait.');
        }

        return $this->redirect(['index2']);
    }

    /**
     * Mencari model Dokter berdasarkan primary key `id_dokter`.
     *
     * @throws NotFoundHttpException jika data tidak ditemukan
     */
    protected function findModel(int $id): Dokter
    {
        if (($model = Dokter::findOne(['id_dokter' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('Data dokter tidak ditemukan.');
    }
}
