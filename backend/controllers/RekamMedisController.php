<?php

namespace backend\controllers;

use common\models\RekamMedis;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * RekamMedisController implements the CRUD actions for RekamMedis model.
 */
class RekamMedisController extends Controller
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
     * Lists all RekamMedis models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => RekamMedis::find(),
            /*
            'pagination' => [
                'pageSize' => 50
            ],
            'sort' => [
                'defaultOrder' => [
                    'id_rekam_medis' => SORT_DESC,
                ]
            ],
            */
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single RekamMedis model.
     * @param int $id_rekam_medis Id Rekam Medis
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id_rekam_medis)
    {
        return $this->render('view', [
            'model' => $this->findModel($id_rekam_medis),
        ]);
    }

    /**
     * Creates a new RekamMedis model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new RekamMedis();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['view', 'id_rekam_medis' => $model->id_rekam_medis]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing RekamMedis model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id_rekam_medis Id Rekam Medis
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id_rekam_medis)
    {
        $model = $this->findModel($id_rekam_medis);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id_rekam_medis' => $model->id_rekam_medis]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing RekamMedis model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id_rekam_medis Id Rekam Medis
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id_rekam_medis)
    {
        $this->findModel($id_rekam_medis)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the RekamMedis model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id_rekam_medis Id Rekam Medis
     * @return RekamMedis the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id_rekam_medis)
    {
        if (($model = RekamMedis::findOne(['id_rekam_medis' => $id_rekam_medis])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
