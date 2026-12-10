<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var string $activeTab */
/** @var array<string, mixed> $data */
/** @var common\models\Layanan[] $layananDb */

use yii\helpers\Html;

$this->title = (string) $data['title'];
$this->params['breadcrumbs'][] = ['label' => 'Layanan', 'url' => ['/layanan/medcheck']];
$this->params['breadcrumbs'][] = $this->title;

$matchedLayananId = null;
$keyword = strtolower((string) ($data['filterKeyword'] ?? ''));
if ($keyword !== '') {
    foreach ($layananDb as $item) {
        if (str_contains(strtolower($item->username_layanan), $keyword) || str_contains(strtolower($item->poli->username_poli ?? ''), $keyword)) {
            $matchedLayananId = (int) $item->id_layanan;
            break;
        }
    }
}
$reservasiUrl = $matchedLayananId !== null
    ? ['/jadwal-dokter/index2', 'layanan_id' => $matchedLayananId]
    : ['/jadwal-dokter/index2'];
?>
<div class="layanan-index">
    <!-- Category Switcher Tabs -->
    <ul class="nav nav-pills mb-4">
        <li class="nav-item">
            <?= Html::a(
                'Vaksin',
                ['/layanan/vaksin'],
                ['class' => 'nav-link' . ($activeTab === 'vaksin' ? ' active' : '')],
            ) ?>
        </li>
        <li class="nav-item">
            <?= Html::a(
                'Medcheck',
                ['/layanan/medcheck'],
                ['class' => 'nav-link' . ($activeTab === 'medcheck' ? ' active' : '')],
            ) ?>
        </li>
        <li class="nav-item">
            <?= Html::a(
                'Poli Umum dan Spesialis',
                ['/layanan/poli'],
                ['class' => 'nav-link' . ($activeTab === 'poli' ? ' active' : '')],
            ) ?>
        </li>
    </ul>

    <!-- Header Card -->
    <div class="card mb-4">
        <div class="card-body p-4 d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
            <div>
                <div class="small text-primary fw-semibold mb-1"><?= Html::encode($data['kicker']) ?></div>
                <h1 class="h3 fw-bold mb-2"><?= Html::encode($data['title']) ?></h1>
                <p class="text-body-secondary mb-0"><?= Html::encode($data['subtitle']) ?></p>
            </div>
            <?= Html::a(
                'Reservasi Sekarang',
                $reservasiUrl,
                ['class' => 'btn btn-primary text-nowrap'],
            ) ?>
        </div>
    </div>

    <!-- Packages Grid -->
    <div class="row g-3 mb-4">
        <?php foreach ($data['packages'] as $pkg): ?>
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            <div class="small text-body-secondary">Estimasi <?= Html::encode($pkg['duration']) ?></div>
                            <h2 class="h5 fw-bold mt-1"><?= Html::encode($pkg['name']) ?></h2>
                            <div class="fs-4 fw-bold text-primary mb-3"><?= Html::encode($pkg['price']) ?></div>
                            <ul class="list-group list-group-flush mb-3">
                                <?php foreach ($pkg['items'] as $item): ?>
                                    <li class="list-group-item px-0 small">
                                        <i class="fa fa-check text-success me-2"></i><?= Html::encode($item) ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <?= Html::a(
                            'Pilih Paket &amp; Jadwal',
                            $reservasiUrl,
                            ['class' => 'btn btn-outline-primary w-100'],
                        ) ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Persiapan Sebelum Kunjungan -->
    <div class="card mb-4">
        <div class="card-body d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <h3 class="h6 fw-bold mb-2">Persiapan Sebelum Kunjungan</h3>
                <ul class="small text-body-secondary mb-0">
                    <?php foreach ($data['prepNotes'] as $note): ?>
                        <li><?= Html::encode($note) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?= Html::a('Tanya Customer Service', ['/customer-service/index2'], ['class' => 'btn btn-outline-secondary btn-sm text-nowrap']) ?>
        </div>
    </div>

    <!-- Poli & Layanan Aktif di Klinik -->
    <?php if ($layananDb !== []): ?>
        <h2 class="h5 fw-bold mb-3">Poli &amp; Layanan Tersedia di Sistem Klinik</h2>
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>Poli</th>
                        <th>Nama Layanan</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($layananDb as $layanan): ?>
                        <tr>
                            <td><?= Html::encode($layanan->poli->username_poli ?? '-') ?></td>
                            <td><?= Html::encode($layanan->username_layanan) ?></td>
                            <td class="text-end">
                                <?= Html::a(
                                    'Cek Jadwal',
                                    ['/jadwal-dokter/index2', 'layanan_id' => $layanan->id_layanan],
                                    ['class' => 'btn btn-primary btn-sm'],
                                ) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
