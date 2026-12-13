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
$namaAdmin = Yii::$app->user->identity?->nama ?? 'Admin Klinik';
$summary = $laporan['summary'];
?>
<div class="site-index">
    <!-- Banner Beranda Admin Klinik -->
    <div class="dashboard-banner text-white rounded-4 p-4 p-lg-5 mb-4">
        <div class="row align-items-center">
            <div class="col-lg-8 position-relative">
                <div class="small text-uppercase fw-semibold opacity-75 mb-1">Portal Admin Klinik</div>
                <h1 class="fw-bold mb-2">Selamat datang, <?= Html::encode($namaAdmin) ?></h1>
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
    </div>
</div>
