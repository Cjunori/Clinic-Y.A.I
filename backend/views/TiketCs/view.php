<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var backend\models\TiketCustomerService $model */

$this->title = $model->id_tiket;
$this->params['breadcrumbs'][] = ['label' => 'Tiket Customer Services', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="tiket-customer-service-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'id_tiket' => $model->id_tiket], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'id_tiket' => $model->id_tiket], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id_tiket',
            'kode_tiket',
            'nik',
            'kategori',
            'subjek',
            'status',
            'ditangani_oleh',
            'dibuat_pada',
            'diubah_pada',
            'waktu_selesai',
        ],
    ]) ?>

</div>
