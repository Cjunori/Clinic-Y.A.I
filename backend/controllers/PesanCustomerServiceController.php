<?php

namespace backend\controllers;

use common\models\PesanCustomerService;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * PesanCustomerServiceController implements the CRUD actions for PesanCustomerService model.
 */
class PesanCustomerServiceController extends Controller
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
     * Lists all PesanCustomerService models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => PesanCustomerService::find(),
            /*
            'pagination' => [
                'pageSize' => 50
            ],
            'sort' => [
                'defaultOrder' => [
                    'id_pesan' => SORT_DESC,
                ]
            ],
            */
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single PesanCustomerService model.
     * @param int $id_pesan Id Pesan
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id_pesan)
    {
        return $this->render('view', [
            'model' => $this->findModel($id_pesan),
        ]);
    }

    /**
     * Creates a new PesanCustomerService model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new PesanCustomerService();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['view', 'id_pesan' => $model->id_pesan]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing PesanCustomerService model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id_pesan Id Pesan
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id_pesan)
    {
        $model = $this->findModel($id_pesan);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id_pesan' => $model->id_pesan]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing PesanCustomerService model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id_pesan Id Pesan
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id_pesan)
    {
        $this->findModel($id_pesan)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the PesanCustomerService model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id_pesan Id Pesan
     * @return PesanCustomerService the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id_pesan)
    {
        if (($model = PesanCustomerService::findOne(['id_pesan' => $id_pesan])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
