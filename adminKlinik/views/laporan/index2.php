<?php

declare(strict_types=1);

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var array $report */

$this->title = 'Laporan Kunjungan Pasien';
$this->params['breadcrumbs'][] = $this->title;

$start = $report['start'];
$end = $report['end'];
$summary = $report['summary'];
$byDoctor = $report['byDoctor'];
$byService = $report['byService'];
?>
<div class="laporan-index">

    <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1"><?= Html::encode($this->title) ?></h1>
            <p class="text-body-secondary small mb-0">
                Rekapitulasi reservasi, kunjungan selesai diperiksa, dan kinerja dokter per periode.
            </p>
        </div>

        <?= Html::beginForm(['index2'], 'get', ['class' => 'd-flex flex-wrap align-items-center gap-2']) ?>
            <input type="date" name="start" value="<?= Html::encode($start) ?>" class="form-control form-control-sm" style="width: auto;">
            <span class="small text-body-secondary">s/d</span>
            <input type="date" name="end" value="<?= Html::encode($end) ?>" class="form-control form-control-sm" style="width: auto;">
            <?= Html::submitButton('Terapkan', ['class' => 'btn btn-yai-primary btn-sm']) ?>
            <?= Html::a(
                '<i class="fa-solid fa-download me-1"></i> Unduh CSV',
                ['export-csv', 'start' => $start, 'end' => $end],
                ['class' => 'btn btn-outline-primary btn-sm'],
            ) ?>
        <?= Html::endForm() ?>
    </div>

    <!-- Ringkasan Statistik -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="yai-card p-3">
                <div class="small text-body-secondary">Total Reservasi</div>
                <div class="fs-3 fw-bold mt-1"><?= $summary['total'] ?></div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="yai-card p-3">
                <div class="small text-body-secondary">Selesai Diperiksa</div>
                <div class="fs-3 fw-bold text-success mt-1"><?= $summary['selesai'] ?></div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="yai-card p-3">
                <div class="small text-body-secondary">Terjadwal / Aktif</div>
                <div class="fs-3 fw-bold text-primary mt-1"><?= $summary['terjadwal'] + $summary['aktif'] ?></div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="yai-card p-3">
                <div class="small text-body-secondary">Dibatalkan</div>
                <div class="fs-3 fw-bold text-danger mt-1"><?= $summary['dibatalkan'] ?></div>
            </div>
        </div>
    </div>

    <!-- Tabel Kunjungan per Dokter & Poli -->
    <div class="yai-card p-4 mb-4">
        <h2 class="h5 fw-bold mb-3">Rekap Kunjungan per Dokter &amp; Poli</h2>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Nama Dokter</th>
                        <th>Poli</th>
                        <th>Spesialisasi</th>
                        <th class="text-end">Total Kunjungan</th>
                        <th class="text-end">Selesai</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($byDoctor)): ?>
                        <tr>
                            <td colspan="5" class="text-center text-body-secondary py-4">
                                Belum ada data dokter atau kunjungan pada periode ini.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($byDoctor as $row): ?>
                            <tr>
                                <td class="fw-semibold"><?= Html::encode($row['username_dokter']) ?></td>
                                <td class="text-body-secondary"><?= Html::encode($row['poli']) ?></td>
                                <td class="text-body-secondary small"><?= Html::encode($row['spesialisasi']) ?></td>
                                <td class="text-end fw-medium"><?= (int) $row['jumlah_kunjungan'] ?></td>
                                <td class="text-end fw-bold text-success"><?= (int) ($row['selesai'] ?? 0) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Tabel Kunjungan per Layanan -->
    <div class="yai-card p-4">
        <h2 class="h5 fw-bold mb-3">Rekapitulasi per Jenis Layanan (Non-Dibatalkan)</h2>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Layanan Klinik</th>
                        <th class="text-end">Jumlah Kunjungan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($byService)): ?>
                        <tr>
                            <td colspan="2" class="text-center text-body-secondary py-4">
                                Belum ada kunjungan pada periode ini.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($byService as $srv): ?>
                            <tr>
                                <td class="fw-semibold"><?= Html::encode($srv['layanan']) ?></td>
                                <td class="text-end fw-bold text-primary"><?= (int) $srv['jumlah'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
