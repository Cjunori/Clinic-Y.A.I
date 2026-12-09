<?php

use common\models\Poli;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Polis';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="poli-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Poli', ['create'], ['class' => 'btn btn-success']) ?>
    </p>


    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id_poli',
            'nama_poli',
            'deskripsi:ntext',
            'aktif',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Poli $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id_poli' => $model->id_poli]);
                 }
            ],
        ],
    ]); ?>


</div>
