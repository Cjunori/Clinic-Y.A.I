<?php

declare(strict_types=1);

/** @var yii\web\View $this */

use yii\helpers\Html;

$this->title = 'Loket Petugas Pendaftaran';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="petugas-pendaftaran-index">
    <div class="card mb-4">
        <div class="card-body p-4 d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
            <div>
                <div class="small text-primary fw-semibold mb-1">Front Desk · Petugas Pendaftaran</div>
                <h1 class="h3 fw-bold mb-1">Antrean &amp; Check-In Pasien</h1>
                <p class="text-body-secondary mb-0">
                    Kelola kedatangan pasien, verifikasi jadwal reservasi, dan perbarui status antrean.
                </p>
            </div>
            <?= Html::a('Refresh Antrean', ['index'], ['class' => 'btn btn-primary text-nowrap']) ?>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-body py-3">
            <div class="small fw-bold mb-1">Catatan Loket Pendaftaran</div>
            <div class="small text-body-secondary">
                Pastikan data pasien dan jadwal kunjungan sudah sesuai sebelum melakukan <em>check-in</em>.
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header fw-bold">Daftar Reservasi &amp; Antrean Hari Ini</div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>No. Antrean</th>
                            <th>Nama Pasien</th>
                            <th>Layanan / Dokter</th>
                            <th>Slot Jam</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($antrean)): ?>
                            <tr>
                                <td colspan="6" class="text-center text-body-secondary py-4">
                                    Belum ada data antrean. Sambungkan variabel <code>$antrean</code> dari controller.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($antrean as $item): ?>
                                <tr>
                                    <td><span class="badge bg-primary"><?= Html::encode($item['no_antrean'] ?? '-') ?></span></td>
                                    <td class="fw-semibold"><?= Html::encode($item['nama_pasien'] ?? '-') ?></td>
                                    <td><?= Html::encode($item['layanan'] ?? '-') ?></td>
                                    <td><?= Html::encode($item['jam'] ?? '-') ?></td>
                                    <td><?= Html::encode($item['status'] ?? 'Terjadwal') ?></td>
                                    <td class="text-end">
                                        <?= Html::a('Check-In', ['check-in', 'id' => $item['id'] ?? 0], [
                                            'class' => 'btn btn-success btn-sm',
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