<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\RekamMedis $model */

$this->title = $model->id_rekam_medis;
$this->params['breadcrumbs'][] = ['label' => 'Rekam Medis', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="rekam-medis-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'id_rekam_medis' => $model->id_rekam_medis], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'id_rekam_medis' => $model->id_rekam_medis], [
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
            'id_rekam_medis',
            'id_reservasi',
            'id_dokter',
            'catatan_pemeriksaan:ntext',
            'diagnosis:ntext',
            'tindakan:ntext',
            'resep:ntext',
            'dibuat_pada',
            'diubah_pada',
        ],
    ]) ?>

</div>
