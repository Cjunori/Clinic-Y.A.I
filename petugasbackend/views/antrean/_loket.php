<?php

declare(strict_types=1);

use common\models\Reservasi;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var Reservasi[] $data */
/** @var string $tanggal */
/** @var bool $semua */
/** @var string $q */
/** @var array<int, string> $filterRoute */

$filterRoute ??= ['/site/index'];
?>
<div class="card yai-card p-3 mb-4">
    <?= Html::beginForm($filterRoute, 'get', ['class' => 'row g-2 align-items-end']) ?>
        <div class="col-md-3">
            <label class="form-label small fw-semibold" for="filter-tanggal">Tanggal praktik</label>
            <input
                class="form-control form-control-sm"
                type="date"
                id="filter-tanggal"
                name="tanggal"
                value="<?= Html::encode($tanggal) ?>"
            >
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-semibold" for="filter-q">Cari kode / pasien / dokter</label>
            <input
                class="form-control form-control-sm"
                type="search"
                id="filter-q"
                name="q"
                placeholder="Kode antrean, NIK, atau nama..."
                value="<?= Html::encode($q) ?>"
            >
        </div>
        <div class="col-md-5 d-flex flex-wrap gap-2">
            <?= Html::submitButton('Terapkan', ['class' => 'btn btn-primary btn-yai-primary btn-sm']) ?>
            <?= Html::a(
                'Semua Tanggal',
                array_merge($filterRoute, ['semua' => '1', 'q' => $q !== '' ? $q : null]),
                ['class' => 'btn btn-sm ' . ($semua ? 'btn-primary' : 'btn-outline-primary')],
            ) ?>
            <?= Html::a('Hari Ini', $filterRoute, ['class' => 'btn btn-outline-secondary btn-sm']) ?>
        </div>
    <?= Html::endForm() ?>
</div>

<div class="card yai-card p-3 p-md-4">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div>
            <h2 class="h5 fw-bold mb-1">Loket Check-In &amp; Manajemen Antrean</h2>
            <p class="text-body-secondary small mb-0">
                Lakukan check-in pasien reservasi online menjadi Menunggu atau daftarkan pasien walk-in.
            </p>
        </div>
        <div>
            <?= Html::a(
                '<i class="fa-solid fa-user-plus me-1"></i> Daftar Pasien Walk-In',
                ['/antrean/walk-in', 'tanggal' => $semua ? '' : $tanggal],
                ['class' => 'btn btn-primary btn-sm'],
            ) ?>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Antrean</th>
                    <th>Pasien</th>
                    <th>Dokter &amp; Slot</th>
                    <th>Status</th>
                    <th class="text-end">Aksi Loket</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($data === []): ?>
                    <tr>
                        <td colspan="5" class="text-center text-body-secondary py-4">
                            Belum ada data reservasi atau antrean untuk filter ini.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($data as $item): ?>
                        <?php
                        $jadwal = $item->jadwal;
                        $pasien = $item->pasien;
                        $namaPasien = $pasien !== null ? $pasien->getNamaLengkap() : ('Pasien #' . $item->nik);
                        $namaDokter = $jadwal?->dokter?->user?->username ?? ('Dokter #' . ($jadwal?->id_dokter ?? '-'));
                        $namaPoli = $jadwal?->layanan?->poli?->nama_poli ?? 'Poli';
                        $namaLayanan = $jadwal?->layanan?->nama_layanan ?? '';
                        $jamSlot = $jadwal !== null
                            ? substr($jadwal->jam_mulai, 0, 5) . '–' . substr($jadwal->jam_selesai, 0, 5)
                            : '-';
                        ?>
                        <tr>
                            <td>
                                <div class="fw-bold text-primary">No. <?= (int) $item->nomor_antrian ?></div>
                                <div class="small text-body-secondary"><code><?= Html::encode($item->kode_antrian) ?></code></div>
                            </td>
                            <td>
                                <div class="fw-semibold"><?= Html::encode($namaPasien) ?></div>
                                <div class="small text-body-secondary">
                                    NIK <?= Html::encode((string) $item->nik) ?>
                                    · <?= Html::encode($item->getJenisLabel()) ?>
                                    · <?= Html::encode($namaLayanan !== '' ? $namaLayanan : $namaPoli) ?>
                                </div>
                                <?php if (!empty($item->keluhan)): ?>
                                    <div class="small text-body-secondary">Keluhan: <?= Html::encode($item->keluhan) ?></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="fw-medium"><?= Html::encode($namaDokter) ?></div>
                                <div class="small text-body-secondary">
                                    <?= $jadwal !== null ? Yii::$app->formatter->asDate($jadwal->tanggal, 'php:d M Y') : '-' ?>
                                    · <code><?= Html::encode($jamSlot) ?></code>
                                </div>
                            </td>
                            <td>
                                <span class="badge <?= $item->getBadgeClass() ?> px-2 py-1">
                                    <?= Html::encode($item->getStatusLabel()) ?>
                                </span>
                            </td>
                            <td class="text-end text-nowrap">
                                <?php if ($item->status === Reservasi::STATUS_TERJADWAL): ?>
                                    <?= Html::a(
                                        'Check-In (Menunggu)',
                                        [
                                            '/antrean/ubah-status',
                                            'id' => $item->id_reservasi,
                                            'status' => Reservasi::STATUS_MENUNGGU,
                                            'tanggal' => $semua ? null : $tanggal,
                                            'semua' => $semua ? '1' : null,
                                        ],
                                        [
                                            'class' => 'btn btn-success btn-sm',
                                            'data' => ['method' => 'post'],
                                        ],
                                    ) ?>
                                <?php elseif ($item->status === Reservasi::STATUS_MENUNGGU): ?>
                                    <?= Html::a(
                                        'Panggil',
                                        [
                                            '/antrean/ubah-status',
                                            'id' => $item->id_reservasi,
                                            'status' => Reservasi::STATUS_PEMERIKSAAN,
                                            'tanggal' => $semua ? null : $tanggal,
                                            'semua' => $semua ? '1' : null,
                                        ],
                                        [
                                            'class' => 'btn btn-info btn-sm text-white',
                                            'data' => ['method' => 'post'],
                                        ],
                                    ) ?>
                                <?php elseif ($item->status === Reservasi::STATUS_PEMERIKSAAN): ?>
                                    <?= Html::a(
                                        'Selesai',
                                        [
                                            '/antrean/ubah-status',
                                            'id' => $item->id_reservasi,
                                            'status' => Reservasi::STATUS_SELESAI,
                                            'tanggal' => $semua ? null : $tanggal,
                                            'semua' => $semua ? '1' : null,
                                        ],
                                        [
                                            'class' => 'btn btn-success btn-sm',
                                            'data' => ['method' => 'post'],
                                        ],
                                    ) ?>
                                <?php endif; ?>

                                <?php if (in_array($item->status, [Reservasi::STATUS_TERJADWAL, Reservasi::STATUS_MENUNGGU], true)): ?>
                                    <?= Html::a(
                                        'Batal',
                                        [
                                            '/antrean/ubah-status',
                                            'id' => $item->id_reservasi,
                                            'status' => Reservasi::STATUS_BATAL,
                                            'tanggal' => $semua ? null : $tanggal,
                                            'semua' => $semua ? '1' : null,
                                        ],
                                        [
                                            'class' => 'btn btn-outline-danger btn-sm ms-1',
                                            'data' => [
                                                'confirm' => 'Batalkan antrean pasien ini?',
                                                'method' => 'post',
                                            ],
                                        ],
                                    ) ?>
                                <?php endif; ?>

                                <?= Html::a(
                                    'Detail',
                                    ['/antrean/view', 'id' => $item->id_reservasi],
                                    ['class' => 'btn btn-outline-secondary btn-sm ms-1'],
                                ) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
