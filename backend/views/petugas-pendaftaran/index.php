<?php

use common\models\PetugasPendaftaran;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Petugas Pendaftarans';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="petugas-pendaftaran-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Petugas Pendaftaran', ['create'], ['class' => 'btn btn-success']) ?>
    </p>


    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id_petugas',
            'id_user',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, PetugasPendaftaran $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id_petugas' => $model->id_petugas]);
                 }
            ],
        ],
    ]); ?>


</div>
