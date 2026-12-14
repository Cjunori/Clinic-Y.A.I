<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var int $totalDokter */
/** @var int $totalJadwal */
/** @var int $totalJadwalAktif */
/** @var array $laporan */
/** @var int $tiketBaru */
/** @var int $tiketDiproses */
/** @var int $tiketTotal */

use yii\helpers\Html;

$this->title = 'Beranda Admin Klinik - Y.A.I KLINIK';
$usernameAdmin = Yii::$app->user->identity?->username ?? 'Admin Klinik';
$summary = $laporan['summary'];
?>
<div class="site-index">
    <!-- Banner Beranda Admin Klinik -->
    <div class="dashboard-banner text-white rounded-4 p-4 p-lg-5 mb-4">
        <div class="row align-items-center">
            <div class="col-lg-8 position-relative">
                <div class="small text-uppercase fw-semibold opacity-75 mb-1">Portal Admin Klinik</div>
                <h1 class="fw-bold mb-2">Selamat datang, <?= Html::encode($usernameAdmin) ?></h1>
                <p class="opacity-75 mb-0">
                    Kelola jadwal praktik dokter, pantau laporan kunjungan pasien per periode, dan tindak lanjuti tiket Customer Service Y.A.I KLINIK.
                </p>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0 position-relative">
                <?= Html::img(
                    Yii::getAlias('@web/images/logo-yai-klinik.svg'),
                    [
                        'alt' => 'Y.A.I KLINIK',
                        'height' => 56,
                        'class' => 'rounded-3 shadow-sm',
                    ],
                ) ?>
            </div>
        </div>
    </div>

    <!-- Ringkasan Tugas Admin Klinik -->
    <div class="row g-4">
        <!-- Tugas 1: Jadwal Dokter -->
        <div class="col-md-4">
            <div class="yai-card p-4 h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="badge rounded-pill text-bg-primary bg-opacity-10 text-primary px-3 py-2 fw-semibold">
                            <i class="fa-regular fa-calendar-check me-1"></i> Jadwal Dokter
                        </span>
                        <span class="text-body-secondary small"><?= $totalDokter ?> Dokter</span>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <div class="yai-stat-card p-3">
                                <div class="small text-body-secondary">Slot Aktif</div>
                                <div class="fs-4 fw-bold text-success"><?= $totalJadwalAktif ?></div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="yai-stat-card p-3">
                                <div class="small text-body-secondary">Total Slot</div>
                                <div class="fs-4 fw-bold"><?= $totalJadwal ?></div>
                            </div>
                        </div>
                    </div>
                    <p class="text-body-secondary small mb-3">
                        Atur ketersediaan jam praktik dokter, kuota pasien per slot, serta pantau jadwal harian klinik.
                    </p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <?= Html::a(
                        '<i class="fa-solid fa-sliders me-1"></i> Kelola Jadwal',
                        ['/jadwal-dokter/index2'],
                        ['class' => 'btn btn-yai-primary btn-sm'],
                    ) ?>
                    <?= Html::a(
                        '<i class="fa-regular fa-eye me-1"></i> Lihat Jadwal',
                        ['/jadwal-dokter/lihat'],
                        ['class' => 'btn btn-outline-primary btn-sm'],
                    ) ?>
                </div>
            </div>
        </div>

        <!-- Tugas 2: Laporan Kunjungan -->
        <div class="col-md-4">
            <div class="yai-card p-4 h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="badge rounded-pill text-bg-info bg-opacity-10 text-info px-3 py-2 fw-semibold">
                            <i class="fa-solid fa-chart-line me-1"></i> Laporan Kunjungan
                        </span>
                        <span class="text-body-secondary small">Periode Berjalan</span>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <div class="yai-stat-card p-3">
                                <div class="small text-body-secondary">Total Reservasi</div>
                                <div class="fs-4 fw-bold"><?= $summary['total'] ?></div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="yai-stat-card p-3">
                                <div class="small text-body-secondary">Selesai Diperiksa</div>
                                <div class="fs-4 fw-bold text-success"><?= $summary['selesai'] ?></div>
                            </div>
                        </div>
                    </div>
                    <p class="text-body-secondary small mb-3">
                        Rekapitulasi kunjungan berdasarkan rentang hari, performa per dokter/poli, layanan, dan ekspor CSV.
                    </p>
                </div>
                <div>
                    <?= Html::a(
                        '<i class="fa-solid fa-file-lines me-1"></i> Buka Laporan Kunjungan',
                        ['/laporan/index2'],
                        ['class' => 'btn btn-yai-primary btn-sm'],
                    ) ?>
                </div>
            </div>
        </div>

        <!-- Tugas 3: Tiket Customer Service -->
        <div class="col-md-4">
            <div class="yai-card p-4 h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="badge rounded-pill text-bg-success bg-opacity-10 text-success px-3 py-2 fw-semibold">
                            <i class="fa-regular fa-comments me-1"></i> Tiket Customer Service
                        </span>
                        <span class="text-body-secondary small"><?= $tiketTotal ?> Total</span>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <div class="yai-stat-card p-3">
                                <div class="small text-body-secondary">Tiket Baru</div>
                                <div class="fs-4 fw-bold text-primary"><?= $tiketBaru ?></div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="yai-stat-card p-3">
                                <div class="small text-body-secondary">Diproses</div>
                                <div class="fs-4 fw-bold text-info"><?= $tiketDiproses ?></div>
                            </div>
                        </div>
                    </div>
                    <p class="text-body-secondary small mb-3">
                        Tinjau pertanyaan maupun masukan pasien dari layanan pelanggan dan kirim balasan penyelesaian.
                    </p>
                </div>
                <div>
                    <?= Html::a(
                        '<i class="fa-solid fa-inbox me-1"></i> Kelola Tiket CS',
                        ['/tiket-cs/index2'],
                        ['class' => 'btn btn-yai-primary btn-sm'],
                    ) ?>
                </div>
            </div>
        </div>
    </div>
</div>
