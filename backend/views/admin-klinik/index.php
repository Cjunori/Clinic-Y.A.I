<?php

use common\models\AdminKlinik;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Admin Kliniks';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="admin-klinik-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Admin Klinik', ['create'], ['class' => 'btn btn-success']) ?>
    </p>


    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id_admin',
            'id_user',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, AdminKlinik $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id_admin' => $model->id_admin]);
                 }
            ],
        ],
    ]); ?>


</div>
