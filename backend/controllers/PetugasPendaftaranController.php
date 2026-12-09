<?php

namespace backend\controllers;

use common\models\PetugasPendaftaran;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * PetugasPendaftaranController implements the CRUD actions for PetugasPendaftaran model.
 */
class PetugasPendaftaranController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'delete' => ['POST'],
                    ],
                ],
            ]
        );
    }

    /**
     * Lists all PetugasPendaftaran models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => PetugasPendaftaran::find(),
            /*
            'pagination' => [
                'pageSize' => 50
            ],
            'sort' => [
                'defaultOrder' => [
                    'id_petugas' => SORT_DESC,
                ]
            ],
            */
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single PetugasPendaftaran model.
     * @param int $id_petugas Id Petugas
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id_petugas)
    {
        return $this->render('view', [
            'model' => $this->findModel($id_petugas),
        ]);
    }

    /**
     * Creates a new PetugasPendaftaran model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new PetugasPendaftaran();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['view', 'id_petugas' => $model->id_petugas]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing PetugasPendaftaran model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id_petugas Id Petugas
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id_petugas)
    {
        $model = $this->findModel($id_petugas);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id_petugas' => $model->id_petugas]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing PetugasPendaftaran model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id_petugas Id Petugas
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id_petugas)
    {
        $this->findModel($id_petugas)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the PetugasPendaftaran model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id_petugas Id Petugas
     * @return PetugasPendaftaran the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id_petugas)
    {
        if (($model = PetugasPendaftaran::findOne(['id_petugas' => $id_petugas])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
