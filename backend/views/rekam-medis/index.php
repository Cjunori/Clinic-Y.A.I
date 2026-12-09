<?php

use common\models\RekamMedis;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Rekam Medis';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="rekam-medis-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Rekam Medis', ['create'], ['class' => 'btn btn-success']) ?>
    </p>


    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id_rekam_medis',
            'id_reservasi',
            'id_dokter',
            'catatan_pemeriksaan:ntext',
            'diagnosis:ntext',
            //'tindakan:ntext',
            //'resep:ntext',
            //'dibuat_pada',
            //'diubah_pada',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, RekamMedis $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id_rekam_medis' => $model->id_rekam_medis]);
                 }
            ],
        ],
    ]); ?>


</div>
