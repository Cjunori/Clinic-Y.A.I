<?php

declare(strict_types=1);

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\JadwalDokter $model */

$this->title = ($model->dokter->pengguna->nama ?? 'Dokter') . ' (' . $model->getNamaHari() . ' · ' . $model->jam_slot . ')';
$this->params['breadcrumbs'][] = ['label' => 'Kelola Jadwal Dokter', 'url' => ['index2']];
$this->params['breadcrumbs'][] = 'Detail #' . $model->id;
\yii\web\YiiAsset::register($this);
?>
<div class="jadwal-dokter-view">

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <h1 class="h3 fw-bold mb-0"><?= Html::encode($this->title) ?></h1>
        <div class="d-flex gap-2">
            <?= Html::a('Ubah', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
            <?= Html::a(
                $model->aktif ? 'Nonaktifkan' : 'Aktifkan',
                ['toggle-aktif', 'id' => $model->id],
                [
                    'class' => $model->aktif ? 'btn btn-warning' : 'btn btn-success',
                    'data' => ['method' => 'post'],
                ],
            ) ?>
            <?= Html::a('Hapus', ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger',
                'data' => [
                    'confirm' => 'Apakah Anda yakin ingin menghapus jadwal ini?',
                    'method' => 'post',
                ],
            ]) ?>
        </div>
    </div>

    <div class="yai-card p-4">
        <?= DetailView::widget([
            'model' => $model,
            'attributes' => [
                'id',
                [
                    'label' => 'Nama Dokter',
                    'value' => $model->dokter->pengguna->nama ?? '-',
                ],
                [
                    'label' => 'Poli',
                    'value' => $model->dokter->poli ?? '-',
                ],
                [
                    'label' => 'Spesialisasi',
                    'value' => $model->dokter->spesialisasi ?? '-',
                ],
                [
                    'label' => 'Hari Praktik',
                    'value' => $model->getNamaHari(),
                ],
                'jam_slot',
                [
                    'label' => 'Kuota Pasien / Slot',
                    'value' => $model->kuota . ' pasien',
                ],
                [
                    'label' => 'Status Slot',
                    'value' => $model->aktif ? 'Aktif' : 'Nonaktif',
                ],
            ],
        ]) ?>
    </div>

</div>
