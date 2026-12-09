<?php

namespace backend\controllers;

use common\models\AdminKlinik;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * AdminKlinikController implements the CRUD actions for AdminKlinik model.
 */
class AdminKlinikController extends Controller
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
     * Lists all AdminKlinik models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => AdminKlinik::find(),
            /*
            'pagination' => [
                'pageSize' => 50
            ],
            'sort' => [
                'defaultOrder' => [
                    'id_admin' => SORT_DESC,
                ]
            ],
            */
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single AdminKlinik model.
     * @param int $id_admin Id Admin
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id_admin)
    {
        return $this->render('view', [
            'model' => $this->findModel($id_admin),
        ]);
    }

    /**
     * Creates a new AdminKlinik model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new AdminKlinik();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['view', 'id_admin' => $model->id_admin]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing AdminKlinik model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id_admin Id Admin
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id_admin)
    {
        $model = $this->findModel($id_admin);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id_admin' => $model->id_admin]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing AdminKlinik model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id_admin Id Admin
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id_admin)
    {
        $this->findModel($id_admin)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the AdminKlinik model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id_admin Id Admin
     * @return AdminKlinik the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id_admin)
    {
        if (($model = AdminKlinik::findOne(['id_admin' => $id_admin])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
