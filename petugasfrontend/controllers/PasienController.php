<?php

namespace petugasfrontend\controllers;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\data\ActiveDataProvider;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use common\models\User;
use petugasfrontend\models\PasienForm;

class PasienController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'], // Hanya petugas yang sudah login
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

    // Menampilkan daftar seluruh pasien
    public function actionIndex()
    {
        $query = User::find();

        // Filter hanya akun dengan role pasien jika kolom role tersedia
        if ((new User())->hasAttribute('role')) {
            $rolePasien = defined('common\models\User::ROLE_PASIEN') ? User::ROLE_PASIEN : 'pasien';
            $query->where(['role' => $rolePasien]);
        }

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => 10],
            'sort' => ['defaultOrder' => ['id' => SORT_DESC]],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    // Form tambah pasien baru oleh petugas
    public function actionCreate()
    {
        $model = new PasienForm();

        if ($model->load(Yii::$app->request->post()) && $model->simpanPasien()) {
            Yii::$app->session->setFlash('success', 'Data pasien baru berhasil ditambahkan.');
            return $this->redirect(['index']);
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    // Melihat detail pasien
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    // Menghapus data pasien
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();
        Yii::$app->session->setFlash('success', 'Data pasien berhasil dihapus.');
        return $this->redirect(['index']);
    }

    protected function findModel($id)
    {
        if (($model = User::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('Data pasien tidak ditemukan.');
    }
}