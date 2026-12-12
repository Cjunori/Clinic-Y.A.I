<?php

declare(strict_types=1);

use common\models\Reservasi;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var int $antreanHariIni */
/** @var int $antreanTerjadwal */
/** @var int $antreanMenunggu */
/** @var Reservasi[] $data */
/** @var string $tanggal */
/** @var bool $semua */
/** @var string $q */

$this->title = 'Beranda Petugas Pendaftaran - Y.A.I KLINIK';
$namaPetugas = Yii::$app->user->identity?->nama ?? 'Petugas Pendaftaran';
?>
<div class="site-index">
    <!-- Banner Beranda Petugas Pendaftaran -->
    <div class="dashboard-banner text-white rounded-4 p-4 p-lg-5 mb-4">
        <div class="row align-items-center">
            <div class="col-lg-8 position-relative">
                <div class="small text-uppercase fw-semibold opacity-75 mb-1">Portal Petugas Pendaftaran</div>
                <h1 class="fw-bold mb-2">Selamat datang, <?= Html::encode($namaPetugas) ?></h1>
                <p class="opacity-75 mb-0">
                    Kelola check-in antrean pasien reservasi online, pemanggilan antrean, dan pendaftaran pasien walk-in Y.A.I KLINIK.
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

    <!-- Ringkasan Antrean & Check-In Hari Ini -->
    <div class="row g-3 mb-4">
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
