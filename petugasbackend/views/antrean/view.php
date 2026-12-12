<?php

declare(strict_types=1);

use common\models\Reservasi;
use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var Reservasi $model */

$this->title = 'Antrean ' . $model->kode_antrian;
$this->params['breadcrumbs'][] = ['label' => 'Antrean & Check-In', 'url' => ['/site/index']];
$this->params['breadcrumbs'][] = $this->title;

$jadwal = $model->jadwal;
$pasien = $model->pasien;
$jamSlot = $jadwal !== null
    ? substr($jadwal->jam_mulai, 0, 5) . '–' . substr($jadwal->jam_selesai, 0, 5)
    : '-';
?>
<div class="antrean-view">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <h1 class="h3 fw-bold mb-0"><?= Html::encode($this->title) ?></h1>
        <?= Html::a('Kembali', ['/site/index', 'tanggal' => $jadwal?->tanggal], ['class' => 'btn btn-outline-secondary btn-sm']) ?>
    </div>

    <div class="card yai-card p-4">
        <?= DetailView::widget([
            'model' => $model,
            'attributes' => [
                'kode_antrian',
                'nomor_antrian',
                ['label' => 'Nama Pasien', 'value' => $pasien !== null ? $pasien->getNamaLengkap() : ('Pasien #' . $model->nik)],
                'nik',
                ['label' => 'No. Telepon', 'value' => $pasien?->no_telp ?? '—'],
                ['label' => 'Sumber Pendaftaran', 'value' => $model->getJenisLabel()],
                ['label' => 'Dokter', 'value' => $jadwal?->dokter?->user?->username ?? '—'],
                ['label' => 'Poli / Layanan', 'value' => ($jadwal?->layanan?->poli?->nama_poli ?? 'Poli') . ' — ' . ($jadwal?->layanan?->nama_layanan ?? '')],
                ['label' => 'Tanggal Praktik', 'value' => $jadwal?->tanggal ?? '—'],
                ['label' => 'Jam Slot', 'value' => $jamSlot],
                'keluhan:ntext',
                ['label' => 'Status', 'value' => $model->getStatusLabel()],
                'waktu_check_in:datetime',
                'waktu_dipanggil:datetime',
                'waktu_selesai:datetime',
                'dibuat_pada:datetime',
            ],
        ]) ?>
    </div>
</div>
