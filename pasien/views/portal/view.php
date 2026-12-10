<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\Reservasi $model */

use yii\helpers\Html;
use yii\widgets\DetailView;

$this->title = 'Tiket ' . $model->kode_antrian;
$this->params['breadcrumbs'][] = ['label' => 'Portal', 'url' => ['antrean']];
$this->params['breadcrumbs'][] = ['label' => 'Antrean & Reservasi', 'url' => ['antrean']];
$this->params['breadcrumbs'][] = $this->title;

$rekam = $model->rekamMedis[0] ?? null;
?>
<div class="portal-view">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h1>Tiket Antrean: <?= Html::encode($model->getNomorAntreanFormatted()) ?></h1>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-outline-secondary btn-sm" onclick="window.print()">
                <i class="fa fa-print"></i> Cetak Tiket
            </button>
            <?php if ($model->isEditableByPatient()): ?>
                <?= Html::a('Ubah Jadwal', ['ubah-jadwal', 'id' => $model->id_reservasi], ['class' => 'btn btn-primary btn-sm']) ?>
                <?= Html::a('Batalkan', ['batalkan', 'id' => $model->id_reservasi], [
                    'class' => 'btn btn-danger btn-sm',
                    'data' => [
                        'confirm' => 'Apakah Anda yakin ingin membatalkan reservasi ini?',
                        'method' => 'post',
                    ],
                ]) ?>
            <?php endif; ?>
            <?= Html::a('Kembali', ['antrean'], ['class' => 'btn btn-outline-secondary btn-sm']) ?>
        </div>
    </div>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'kode_antrian',
            [
                'label' => 'Nomor Antrean',
                'value' => $model->getNomorAntreanFormatted(),
            ],
            [
                'label' => 'Pasien',
                'value' => ($model->pasien->user->username ?? '-') . ' (NIK: ' . $model->nik . ')',
            ],
            [
                'label' => 'Dokter',
                'value' => $model->jadwal->dokter->user->username ?? '-',
            ],
            [
                'label' => 'Poli / Layanan',
                'value' => ($model->jadwal->layanan->poli->username_poli ?? '-') . ' — ' . ($model->jadwal->layanan->username_layanan ?? '-'),
            ],
            [
                'label' => 'Tanggal Kunjungan',
                'value' => Yii::$app->formatter->asDate($model->jadwal->tanggal ?? '', 'php:d M Y'),
            ],
            [
                'label' => 'Jam Praktik',
                'value' => substr((string) ($model->jadwal->jam_mulai ?? ''), 0, 5) . ' - ' . substr((string) ($model->jadwal->jam_selesai ?? ''), 0, 5) . ' WIB',
            ],
            'keluhan:ntext',
            [
                'attribute' => 'status',
                'format' => 'raw',
                'value' => '<span class="badge ' . $model->getBadgeClass() . '">' . Html::encode($model->getStatusLabel()) . '</span>',
            ],
            'dibuat_pada',
        ],
    ]) ?>

    <?php if ($rekam !== null): ?>
        <h2 class="h5 fw-bold mt-4 mb-3">Hasil Pemeriksaan Dokter</h2>
        <?= DetailView::widget([
            'model' => $rekam,
            'attributes' => [
                'catatan_pemeriksaan:ntext',
                'diagnosis:ntext',
                'tindakan:ntext',
                'resep:ntext',
                'dibuat_pada',
            ],
        ]) ?>
    <?php endif; ?>
</div>
