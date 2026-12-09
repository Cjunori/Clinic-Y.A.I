<?php

use backend\models\TiketCustomerService;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Tiket Customer Services';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="tiket-customer-service-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Tiket Customer Service', ['create'], ['class' => 'btn btn-success']) ?>
    </p>


    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id_tiket',
            'kode_tiket',
            'nik',
            'kategori',
            'subjek',
            //'status',
            //'ditangani_oleh',
            //'dibuat_pada',
            //'diubah_pada',
            //'waktu_selesai',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, TiketCustomerService $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id_tiket' => $model->id_tiket]);
                 }
            ],
        ],
    ]); ?>


</div>
