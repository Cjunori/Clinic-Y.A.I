<?php

declare(strict_types=1);

/** @var yii\web\View $this */

use yii\helpers\Html;

$this->title = 'Loket Petugas Pendaftaran';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="petugas-pendaftaran-index">
    <!-- Blok 1: Header Halaman -->
    <div class="card mb-4">
        <div class="card-body p-4 d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
            <div>
                <div class="small text-body-secondary fw-semibold mb-1">Petugas Pendaftaran · Front Desk</div>
                <h1 class="h3 fw-bold mb-1">Antrean &amp; Check-In Pasien</h1>
                <p class="text-body-secondary mb-0">
                    Kelola kedatangan pasien, verifikasi jadwal reservasi, dan perbarui status antrean harian.
                </p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <?= Html::a('Refresh Antrean', ['index'], ['class' => 'btn btn-primary text-nowrap']) ?>
                <?= Html::a('Jadwal Dokter', ['/jadwal-dokter/index'], ['class' => 'btn btn-outline-secondary text-nowrap']) ?>
            </div>
        </div>
    </div>

    <!-- Blok 2: Ringkasan Antrean -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="small text-body-secondary">Total Reservasi Hari Ini</div>
                    <div class="fs-3 fw-bold mt-1"><?= Html::encode($totalReservasi ?? 0) ?></div>
                    <div class="small text-body-secondary mt-1">Jadwal masuk loket</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="small text-body-secondary">Sudah Check-In</div>
                    <div class="fs-3 fw-bold mt-1"><?= Html::encode($sudahCheckIn ?? 0) ?></div>
                    <div class="small text-body-secondary mt-1">Pasien terverifikasi</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="small text-body-secondary">Menunggu Kedatangan</div>
                    <div class="fs-3 fw-bold mt-1"><?= Html::encode($menungguKedatangan ?? 0) ?></div>
                    <div class="small text-body-secondary mt-1">Belum melakukan check-in</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Blok 3: Tabel Data Utama -->
    <div class="card">
        <div class="card-header fw-bold">Daftar Reservasi &amp; Antrean Hari Ini</div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>No. Antrean</th>
                            <th>Nama Pasien</th>
                            <th>Layanan / Jam</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($antrean)): ?>
                            <tr>
                                <td colspan="5" class="text-center text-body-secondary py-4">
                                    Belum ada data antrean ditampilkan.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($antrean as $item): ?>
                                <tr>
                                    <td><code><?= Html::encode($item['no_antrean'] ?? '-') ?></code></td>
                                    <td class="fw-semibold"><?= Html::encode($item['nama_pasien'] ?? '-') ?></td>
                                    <td>
                                        <?= Html::encode($item['layanan'] ?? '-') ?>
                                        <div class="small text-body-secondary"><?= Html::encode($item['jam'] ?? '-') ?></div>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">
                                            <?= Html::encode($item['status'] ?? 'Terjadwal') ?>
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <?= Html::a('Check-In', ['check-in', 'id' => $item['id'] ?? 0], [
                                            'class' => 'btn btn-primary btn-sm',
                                            'data-method' => 'post',
                                        ]) ?>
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