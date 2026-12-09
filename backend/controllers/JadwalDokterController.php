<?php

namespace backend\controllers;

use backend\models\JadwalDokter;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * JadwalDokterController implements the CRUD actions for JadwalDokter model.
 */
class JadwalDokterController extends Controller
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
     * Lists all JadwalDokter models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => JadwalDokter::find(),
            /*
            'pagination' => [
                'pageSize' => 50
            ],
            'sort' => [
                'defaultOrder' => [
                    'id_jadwal' => SORT_DESC,
                ]
            ],
            */
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single JadwalDokter model.
     * @param int $id_jadwal Id Jadwal
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id_jadwal)
    {
        return $this->render('view', [
            'model' => $this->findModel($id_jadwal),
        ]);
    }

    /**
     * Creates a new JadwalDokter model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new JadwalDokter();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['view', 'id_jadwal' => $model->id_jadwal]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing JadwalDokter model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id_jadwal Id Jadwal
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id_jadwal)
    {
        $model = $this->findModel($id_jadwal);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id_jadwal' => $model->id_jadwal]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing JadwalDokter model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id_jadwal Id Jadwal
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id_jadwal)
    {
        $this->findModel($id_jadwal)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the JadwalDokter model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id_jadwal Id Jadwal
     * @return JadwalDokter the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id_jadwal)
    {
        if (($model = JadwalDokter::findOne(['id_jadwal' => $id_jadwal])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
