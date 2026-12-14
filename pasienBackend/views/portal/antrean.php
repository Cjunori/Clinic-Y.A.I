<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\Pasien|null $PasienBackend */
/** @var common\models\Reservasi|null $activeQueue */
/** @var common\models\Reservasi[] $reservations */

use yii\helpers\Html;

$this->title = 'Antrean dan Reservasi';
$this->params['breadcrumbs'][] = ['label' => 'Portal', 'url' => ['antrean']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="portal-antrean">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h1 class="h3 fw-bold mb-1">Portal Pasien — Antrean dan Reservasi</h1>
            <p class="text-body-secondary small mb-0">
                Pantau nomor antrean aktif dan kelola tiket reservasi Anda.
            </p>
        </div>
        <div class="d-flex gap-2">
            <?= Html::a('+ Buat Reservasi Baru', ['/jadwal-dokter/index2'], ['class' => 'btn btn-success btn-sm']) ?>
            <?= Html::a('Riwayat Pemeriksaan', ['riwayat'], ['class' => 'btn btn-outline-primary btn-sm']) ?>
            <?= Html::a('Profil Pasien', ['profil'], ['class' => 'btn btn-outline-secondary btn-sm']) ?>
        </div>
    </div>

    <?php if ($PasienBackend === null): ?>
        <div class="alert alert-warning">
            Profil PasienBackend Anda belum lengkap (NIK belum terdaftar).
            <?= Html::a('Lengkapi Profil Pasien Sekarang', ['profil'], ['class' => 'alert-link']) ?>.
        </div>
    <?php else: ?>
        <!-- Status Antrean Aktif -->
        <?php if ($activeQueue !== null): ?>
            <div class="dashboard-banner text-white rounded-4 p-4 mb-4">
                <div class="row align-items-center g-3">
                    <div class="col-md-8">
                        <div class="small text-uppercase opacity-75">Status Antrean Aktif Anda</div>
                        <h2 class="h4 fw-bold mb-1">
                            <?= Html::encode($activeQueue->jadwal->dokter->user->username ?? 'Dokter') ?>
                        </h2>
                        <div class="small opacity-75">
                            <?= Html::encode($activeQueue->jadwal->layanan->poli->nama_poli ?? 'Poli') ?>
                            · <?= Html::encode($activeQueue->jadwal->layanan->nama_layanan ?? '') ?>
                            · <?= Html::encode(Yii::$app->formatter->asDate($activeQueue->jadwal->tanggal ?? '', 'php:d M Y')) ?>
                            · <?= Html::encode(substr((string) ($activeQueue->jadwal->jam_mulai ?? ''), 0, 5)) ?>–<?= Html::encode(substr((string) ($activeQueue->jadwal->jam_selesai ?? ''), 0, 5)) ?> WIB
                        </div>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <div class="small opacity-75">Nomor Antrean</div>
                        <div class="fs-2 fw-bold"><?= Html::encode($activeQueue->getNomorAntreanFormatted()) ?></div>
                        <div class="small">
                            Kode: <strong><?= Html::encode($activeQueue->kode_antrian) ?></strong>
                            · Status: <strong><?= Html::encode($activeQueue->getStatusLabel()) ?></strong>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="card mb-4">
                <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div>
                        <h2 class="h6 fw-bold mb-1">Belum Ada Antrean Aktif</h2>
                        <p class="small text-body-secondary mb-0">
                            Buat janji temu dengan dokter untuk mendapatkan nomor antrean digital.
                        </p>
                    </div>
                    <?= Html::a('Buat Janji Temu', ['/jadwal-dokter/index2'], ['class' => 'btn btn-primary btn-sm']) ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Daftar Tiket Reservasi -->
        <h2 class="h5 fw-bold mb-3">Daftar Tiket Reservasi Saya</h2>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>No. Antrean</th>
                        <th>Kode Booking</th>
                        <th>Dokter &amp; Poli</th>
                        <th>Tanggal &amp; Jam</th>
                        <th>Keluhan</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($reservations === []): ?>
                        <tr>
                            <td colspan="7" class="text-center text-body-secondary py-4">
                                Anda belum memiliki riwayat reservasi.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($reservations as $r): ?>
                            <tr>
                                <td class="fw-bold text-primary"><?= Html::encode($r->getNomorAntreanFormatted()) ?></td>
                                <td><code><?= Html::encode($r->kode_antrian) ?></code></td>
                                <td>
                                    <div class="fw-semibold"><?= Html::encode($r->jadwal->dokter->user->username ?? 'Dokter') ?></div>
                                    <div class="small text-body-secondary">
                                        <?= Html::encode(($r->jadwal->layanan->poli->nama_poli ?? '-') . ' — ' . ($r->jadwal->layanan->nama_layanan ?? '-')) ?>
                                    </div>
                                </td>
                                <td>
                                    <div><?= Html::encode(Yii::$app->formatter->asDate($r->jadwal->tanggal ?? '', 'php:d M Y')) ?></div>
                                    <div class="small text-body-secondary">
                                        <code><?= Html::encode(substr((string) ($r->jadwal->jam_mulai ?? ''), 0, 5)) ?>–<?= Html::encode(substr((string) ($r->jadwal->jam_selesai ?? ''), 0, 5)) ?> WIB</code>
                                    </div>
                                </td>
                                <td class="small"><?= Html::encode($r->keluhan ?: '-') ?></td>
                                <td>
                                    <span class="badge <?= $r->getBadgeClass() ?>">
                                        <?= Html::encode($r->getStatusLabel()) ?>
                                    </span>
                                </td>
                                <td class="text-end text-nowrap">
                                    <?= Html::a(
                                        '<i class="fa fa-eye"></i>',
                                        ['view', 'id' => $r->id_reservasi],
                                        ['class' => 'btn btn-info btn-sm text-white', 'title' => 'Detail Tiket'],
                                    ) ?>
                                    <?php if ($r->isEditableByPatient()): ?>
                                        <?= Html::a(
                                            '<i class="fa fa-pencil"></i> Ubah Jadwal',
                                            ['ubah-jadwal', 'id' => $r->id_reservasi],
                                            ['class' => 'btn btn-primary btn-sm'],
                                        ) ?>
                                        <?= Html::a(
                                            '<i class="fa fa-trash"></i> Batalkan',
                                            ['batalkan', 'id' => $r->id_reservasi],
                                            [
                                                'class' => 'btn btn-danger btn-sm',
                                                'data' => [
                                                    'confirm' => 'Apakah Anda yakin ingin membatalkan reservasi ini?',
                                                    'method' => 'post',
                                                ],
                                            ],
                                        ) ?>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
