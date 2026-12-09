<?php

namespace backend\controllers;

use backend\models\TiketCustomerService;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * TiketCustomerServiceController implements the CRUD actions for TiketCustomerService model.
 */
class TiketCustomerServiceController extends Controller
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
     * Lists all TiketCustomerService models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => TiketCustomerService::find(),
            /*
            'pagination' => [
                'pageSize' => 50
            ],
            'sort' => [
                'defaultOrder' => [
                    'id_tiket' => SORT_DESC,
                ]
            ],
            */
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single TiketCustomerService model.
     * @param int $id_tiket Id Tiket
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id_tiket)
    {
        return $this->render('view', [
            'model' => $this->findModel($id_tiket),
        ]);
    }

    /**
     * Creates a new TiketCustomerService model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new TiketCustomerService();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['view', 'id_tiket' => $model->id_tiket]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing TiketCustomerService model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id_tiket Id Tiket
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id_tiket)
    {
        $model = $this->findModel($id_tiket);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id_tiket' => $model->id_tiket]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing TiketCustomerService model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id_tiket Id Tiket
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id_tiket)
    {
        $this->findModel($id_tiket)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the TiketCustomerService model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id_tiket Id Tiket
     * @return TiketCustomerService the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id_tiket)
    {
        if (($model = TiketCustomerService::findOne(['id_tiket' => $id_tiket])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
