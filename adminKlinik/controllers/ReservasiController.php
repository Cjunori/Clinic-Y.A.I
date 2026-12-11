<?php

namespace adminKlinik\controllers;

use adminKlinik\models\Reservasi;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * ReservasiController implements the CRUD actions for Reservasi model.
 */
class ReservasiController extends Controller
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
     * Lists all Reservasi models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => Reservasi::find(),
            /*
            'pagination' => [
                'pageSize' => 50
            ],
            'sort' => [
                'defaultOrder' => [
                    'id_reservasi' => SORT_DESC,
                ]
            ],
            */
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Reservasi model.
     * @param int $id_reservasi Id Reservasi
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id_reservasi)
    {
        return $this->render('view', [
            'model' => $this->findModel($id_reservasi),
        ]);
    }

    /**
     * Creates a new Reservasi model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Reservasi();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['view', 'id_reservasi' => $model->id_reservasi]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing Reservasi model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id_reservasi Id Reservasi
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id_reservasi)
    {
        $model = $this->findModel($id_reservasi);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id_reservasi' => $model->id_reservasi]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Reservasi model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id_reservasi Id Reservasi
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id_reservasi)
    {
        $this->findModel($id_reservasi)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Reservasi model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id_reservasi Id Reservasi
     * @return Reservasi the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id_reservasi)
    {
        if (($model = Reservasi::findOne(['id_reservasi' => $id_reservasi])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
