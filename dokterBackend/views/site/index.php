<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\Dokter|null $dokter */
/** @var int $totalJadwal */
/** @var int $totalJadwalAktif */
/** @var int $konsultasiHariIni */
/** @var int $konsultasiMenunggu */
/** @var int $konsultasiDiperiksa */
/** @var int $konsultasiSelesai */

use yii\helpers\Html;

$this->title = 'Beranda Dokter - Y.A.I KLINIK';
$namaDokter = Yii::$app->user->identity?->nama ?? 'Dokter';
?>
<div class="site-index">
    <!-- Banner Beranda Portal Dokter -->
    <div class="dashboard-banner text-white rounded-4 p-4 p-lg-5 mb-4">
        <div class="row align-items-center">
            <div class="col-lg-8 position-relative">
                <div class="small text-uppercase fw-semibold opacity-75 mb-1">Portal Pribadi Dokter</div>
                <h1 class="fw-bold mb-2">Selamat datang, <?= Html::encode($namaDokter) ?></h1>
                <p class="opacity-75 mb-0">
                    Kelola jadwal praktik pribadi Anda dan lakukan konsultasi serta pencatatan hasil pemeriksaan pasien Y.A.I KLINIK.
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

    <?php if ($dokter === null): ?>
        <div class="alert alert-warning">
            Akun Anda belum terhubung dengan profil dokter pada database klinik.
        </div>
    <?php endif; ?>

    <!-- Ringkasan Portal Dokter: Hanya Jadwal Praktik & Konsultasi -->
    <div class="row g-4">
        <!-- Menu 1: Jadwal Praktik Saya -->
        <div class="col-md-6">
            <div class="yai-card p-4 h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="badge rounded-pill text-bg-primary bg-opacity-10 text-primary px-3 py-2 fw-semibold">
                            <i class="fa-regular fa-calendar-check me-1"></i> Jadwal Praktik Saya
                        </span>
                        <span class="text-body-secondary small">
                            <?= Html::encode($dokter?->spesialisasi ?? 'Dokter Klinik') ?>
                        </span>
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
                                <div class="small text-body-secondary">Total Slot Saya</div>
                                <div class="fs-4 fw-bold"><?= $totalJadwal ?></div>
                            </div>
                        </div>
                    </div>
                    <p class="text-body-secondary small mb-3">
                        Atur jadwal jam praktik, kuota pasien per slot, dan aktifkan atau nonaktifkan jadwal praktik Anda.
                    </p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <?= Html::a(
                        '<i class="fa-solid fa-sliders me-1"></i> Kelola Jadwal Praktik',
                        ['/jadwal-dokter/index2'],
                        ['class' => 'btn btn-yai-primary btn-sm'],
                    ) ?>
                    <?= Html::a(
                        '<i class="fa-solid fa-plus me-1"></i> Tambah Jadwal',
                        ['/jadwal-dokter/create'],
                        ['class' => 'btn btn-outline-primary btn-sm'],
                    ) ?>
                </div>
            </div>
        </div>

        <!-- Menu 2: Konsultasi Hari Ini -->
        <div class="col-md-6">
            <div class="yai-card p-4 h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="badge rounded-pill text-bg-info bg-opacity-10 text-info px-3 py-2 fw-semibold">
                            <i class="fa-solid fa-stethoscope me-1"></i> Konsultasi Hari Ini
                        </span>
                        <span class="text-body-secondary small"><?= $konsultasiHariIni ?> Terjadwal</span>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-4">
                            <div class="yai-stat-card p-3">
                                <div class="small text-body-secondary">Menunggu</div>
                                <div class="fs-4 fw-bold text-primary"><?= $konsultasiMenunggu ?></div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="yai-stat-card p-3">
                                <div class="small text-body-secondary">Diperiksa</div>
                                <div class="fs-4 fw-bold text-info"><?= $konsultasiDiperiksa ?></div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="yai-stat-card p-3">
                                <div class="small text-body-secondary">Selesai</div>
                                <div class="fs-4 fw-bold text-success"><?= $konsultasiSelesai ?></div>
                            </div>
                        </div>
                    </div>
                    <p class="text-body-secondary small mb-3">
                        Panggil pasien yang sudah check-in dan catat hasil pemeriksaan (diagnosis, tindakan, resep) ke rekam medis.
                    </p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <?= Html::a(
                        '<i class="fa-solid fa-notes-medical me-1"></i> Buka Daftar Konsultasi',
                        ['/dokter/index2'],
                        ['class' => 'btn btn-yai-primary btn-sm'],
                    ) ?>
                    <?= Html::a(
                        '<i class="fa-regular fa-calendar me-1"></i> Semua Tanggal',
                        ['/dokter/index2', 'semua' => '1'],
                        ['class' => 'btn btn-outline-primary btn-sm'],
                    ) ?>
                </div>
            </div>
        </div>
    </div>
</div>
