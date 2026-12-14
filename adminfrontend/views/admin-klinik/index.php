<?php

declare(strict_types=1);

/** @var yii\web\View $this */

use yii\helpers\Html;

$this->title = 'Dashboard Admin Klinik';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="admin-klinik-index">
    <!-- Blok 1: Header Halaman -->
    <div class="card mb-4">
        <div class="card-body p-4 d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
            <div>
                <div class="small text-body-secondary fw-semibold mb-1">Admin Klinik · Operasional</div>
                <h1 class="h3 fw-bold mb-1">Dashboard Admin Klinik</h1>
                <p class="text-body-secondary mb-0">
                    Kelola data layanan, jadwal praktik, dan tiket bantuan pasien secara terstruktur.
                </p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <?= Html::a('Kelola Layanan', ['/layanan/medcheck'], ['class' => 'btn btn-primary text-nowrap']) ?>
                <?= Html::a('Tiket CS', ['/customer-service/index2'], ['class' => 'btn btn-outline-secondary text-nowrap']) ?>
            </div>
        </div>
    </div>

    <!-- Blok 2: Ringkasan Data -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="small text-body-secondary">Layanan Aktif</div>
                    <div class="fs-3 fw-bold mt-1"><?= Html::encode($totalLayanan ?? 0) ?></div>
                    <div class="small text-body-secondary mt-1">Vaksin, MCU &amp; Poli</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="small text-body-secondary">Tiket CS Menunggu</div>
                    <div class="fs-3 fw-bold mt-1"><?= Html::encode($tiketMenunggu ?? 0) ?></div>
                    <div class="small text-body-secondary mt-1">Perlu ditindaklanjuti</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="small text-body-secondary">Jadwal Praktik Aktif</div>
                    <div class="fs-3 fw-bold mt-1"><?= Html::encode($totalJadwal ?? 0) ?></div>
                    <div class="small text-body-secondary mt-1">Dokter umum &amp; spesialis</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Blok 3: Tabel Data Utama -->
    <div class="card">
        <div class="card-header fw-bold">Daftar Data Operasional Klinik</div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Kode / ID</th>
                            <th>Informasi Utama</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($items)): ?>
                            <tr>
                                <td colspan="4" class="text-center text-body-secondary py-4">
                                    Belum ada data ditampilkan.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($items as $row): ?>
                                <tr>
                                    <td><code><?= Html::encode($row['kode'] ?? '-') ?></code></td>
                                    <td class="fw-semibold"><?= Html::encode($row['judul'] ?? '-') ?></td>
                                    <td>
                                        <span class="badge bg-secondary">
                                            <?= Html::encode($row['status'] ?? 'Aktif') ?>
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <?= Html::a('Detail', ['view', 'id' => $row['id'] ?? 0], ['class' => 'btn btn-primary btn-sm']) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>