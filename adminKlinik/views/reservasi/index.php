<?php

use adminKlinik\models\Reservasi;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Reservasis';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="reservasi-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Reservasi', ['create'], ['class' => 'btn btn-success']) ?>
    </p>


    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id_reservasi',
            'kode_antrian',
            'nomor_antrian',
            'nik',
            'id_jadwal',
            //'keluhan:ntext',
            //'jenis_pendaftaran',
            //'status',
            //'waktu_check_in',
            //'waktu_dipanggil',
            //'waktu_selesai',
            //'dibuat_oleh',
            //'dibuat_pada',
            //'diubah_pada',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Reservasi $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id_reservasi' => $model->id_reservasi]);
                 }
            ],
        ],
    ]); ?>


</div>
