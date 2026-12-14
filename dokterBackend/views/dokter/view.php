<?php

declare(strict_types=1);

use common\models\Reservasi;
use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var Reservasi $model */

$pasien = $model->pasien;
$jadwal = $model->jadwal;
$rekam = $model->rekamMedisUtama;
$namaPasien = $pasien !== null ? $pasien->getNamaLengkap() : ('Pasien #' . $model->nik);
$jamSlot = $jadwal !== null
    ? substr($jadwal->jam_mulai, 0, 5) . '–' . substr($jadwal->jam_selesai, 0, 5)
    : '-';

$this->title = 'Konsultasi ' . $model->kode_antrian . ' — ' . $namaPasien;
$this->params['breadcrumbs'][] = ['label' => 'Konsultasi', 'url' => ['index2', 'tanggal' => $jadwal?->tanggal]];
$this->params['breadcrumbs'][] = $model->kode_antrian;
?>
<div class="dokter-konsultasi-view">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <h1 class="h3 fw-bold mb-0"><?= Html::encode($this->title) ?></h1>
        <div class="d-flex gap-2">
            <?php if (!in_array($model->status, [Reservasi::STATUS_BATAL, Reservasi::STATUS_TIDAK_HADIR], true)): ?>
                <?= Html::a(
                    $rekam !== null ? 'Edit Hasil Pemeriksaan' : 'Catat Pemeriksaan',
                    ['periksa', 'id' => $model->id_reservasi],
                    ['class' => 'btn btn-yai-primary btn-sm'],
                ) ?>
            <?php endif; ?>
            <?= Html::a('Kembali', ['index2', 'tanggal' => $jadwal?->tanggal], ['class' => 'btn btn-outline-secondary btn-sm']) ?>
        </div>
    </div>

    <div class="yai-card p-4 mb-4">
        <h2 class="h5 fw-bold mb-3">Informasi Antrean &amp; Pasien</h2>
        <?= DetailView::widget([
            'model' => $model,
            'attributes' => [
                'kode_antrian',
                'nomor_antrian',
                ['label' => 'Nama Pasien', 'value' => $namaPasien],
                'nik',
                ['label' => 'No. Telepon', 'value' => $pasien?->no_telp ?? '—'],
                ['label' => 'Tanggal Praktik', 'value' => $jadwal?->tanggal ?? '—'],
                ['label' => 'Jam Slot', 'value' => $jamSlot],
                ['label' => 'Poli / Layanan', 'value' => ($jadwal?->layanan?->poli?->nama_poli ?? 'Poli') . ' — ' . ($jadwal?->layanan?->nama_layanan ?? '')],
                'keluhan:ntext',
                ['label' => 'Status', 'value' => $model->getStatusLabel()],
                'waktu_check_in:datetime',
                'waktu_dipanggil:datetime',
                'waktu_selesai:datetime',
            ],
        ]) ?>
    </div>

    <div class="yai-card p-4">
        <h2 class="h5 fw-bold mb-3">Hasil Pemeriksaan (Rekam Medis)</h2>
        <?php if ($rekam === null): ?>
            <p class="text-body-secondary mb-0">Belum ada hasil pemeriksaan dokter untuk antrean ini.</p>
        <?php else: ?>
            <?= DetailView::widget([
                'model' => $rekam,
                'attributes' => [
                    'diagnosis:ntext',
                    'tindakan:ntext',
                    ['label' => 'Resep Obat / Vaksin', 'value' => $rekam->resep ?: '—'],
                    'catatan_pemeriksaan:ntext',
                    'dibuat_pada:datetime',
                    'diubah_pada:datetime',
                ],
            ]) ?>
        <?php endif; ?>
    </div>
</div>
