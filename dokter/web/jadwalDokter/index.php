<?php

use backend\models\JadwalDokter;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Jadwal Dokters';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="jadwal-dokter-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Jadwal Dokter', ['create'], ['class' => 'btn btn-success']) ?>
    </p>


    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id_jadwal',
            'id_dokter',
            'id_layanan',
            'tanggal',
            'jam_mulai',
            //'jam_selesai',
            //'kuota',
            //'aktif',
            //'dibuat_pada',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, JadwalDokter $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id_jadwal' => $model->id_jadwal]);
                 }
            ],
        ],
    ]); ?>


</div>
