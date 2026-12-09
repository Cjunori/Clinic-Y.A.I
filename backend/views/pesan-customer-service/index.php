<?php

use common\models\PesanCustomerService;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Pesan Customer Services';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="pesan-customer-service-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Pesan Customer Service', ['create'], ['class' => 'btn btn-success']) ?>
    </p>


    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id_pesan',
            'id_tiket',
            'id_pengguna',
            'pesan:ntext',
            'dibuat_pada',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, PesanCustomerService $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id_pesan' => $model->id_pesan]);
                 }
            ],
        ],
    ]); ?>


</div>
