<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var adminKlinik\models\Reservasi $model */

$this->title = $model->id_reservasi;
$this->params['breadcrumbs'][] = ['label' => 'Reservasis', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="reservasi-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'id_reservasi' => $model->id_reservasi], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'id_reservasi' => $model->id_reservasi], [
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
            'id_reservasi',
            'kode_antrian',
            'nomor_antrian',
            'nik',
            'id_jadwal',
            'keluhan:ntext',
            'jenis_pendaftaran',
            'status',
            'waktu_check_in',
            'waktu_dipanggil',
            'waktu_selesai',
            'dibuat_oleh',
            'dibuat_pada',
            'diubah_pada',
        ],
    ]) ?>

</div>
