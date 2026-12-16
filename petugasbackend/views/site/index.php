<?php

declare(strict_types=1);

use common\models\Reservasi;

/** @var yii\web\View $this */
/** @var int $antreanHariIni */
/** @var int $antreanTerjadwal */
/** @var int $antreanMenunggu */
/** @var Reservasi[] $data */
/** @var string $tanggal */
/** @var bool $semua */
/** @var string $q */

$this->title = 'Beranda Petugas Pendaftaran - Y.A.I KLINIK';
?>
<div class="site-index pt-4">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-5">
        <div>
            <h1 class="h3 fw-bold mb-1">Loket Check-In &amp; Manajemen Antrean</h1>
            <p class="text-body-secondary small mb-0">
                Kelola check-in antrean pasien reservasi online, pemanggilan antrean, dan pendaftaran pasien walk-in Y.A.I KLINIK.
            </p>
        </div>
    </div>

    <!-- Ringkasan Antrean & Check-In Hari Ini -->
    <div class="row g-3 mb-5">
        <div class="col-md-4">
            <div class="card yai-card p-3">
                <div class="small text-body-secondary">Total Antrean Hari Ini</div>
                <div class="fs-3 fw-bold mt-1"><?= $antreanHariIni ?></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card yai-card p-3">
                <div class="small text-body-secondary">Perlu Check-In (Terjadwal)</div>
                <div class="fs-3 fw-bold text-primary mt-1"><?= $antreanTerjadwal ?></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card yai-card p-3">
                <div class="small text-body-secondary">Sedang Menunggu</div>
                <div class="fs-3 fw-bold text-success mt-1"><?= $antreanMenunggu ?></div>
            </div>
        </div>
    </div>

    <!-- Loket Antrean & Check-In -->
    <?= $this->render('/antrean/_loket', [
        'data' => $data,
        'tanggal' => $tanggal,
        'semua' => $semua,
        'q' => $q,
        'filterRoute' => ['/site/index'],
    ]) ?>
</div>
