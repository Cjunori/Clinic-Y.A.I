<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\JadwalDokter[] $data */
/** @var common\models\Dokter[] $dokterList */
/** @var common\models\Layanan[] $layananList */
/** @var string $tanggal */
/** @var string $selectedDokterId */
/** @var string $selectedLayananId */

use yii\helpers\Html;

$this->title = 'Jadwal dan Dokter';
$this->params['breadcrumbs'][] = $this->title;

$today = date('Y-m-d');
$tomorrow = date('Y-m-d', strtotime('+1 day'));
$dayAfter = date('Y-m-d', strtotime('+2 days'));
?>
<div class="jadwal-dokter-index">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h1 class="h3 fw-bold mb-1">Jadwal Dokter &amp; Reservasi</h1>
            <p class="text-body-secondary small mb-0">
                Langkah 1: Pilih layanan, dokter, dan tanggal · Langkah 2: Pilih slot jam praktik · Langkah 3: Konfirmasi &amp; dapatkan nomor antrean.
            </p>
        </div>
        <?= Html::a(
            'Portal Antrean Saya',
            ['/portal/antrean'],
            ['class' => 'btn btn-outline-primary btn-sm'],
        ) ?>
    </div>

    <!-- Filter Jadwal -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="d-flex flex-wrap gap-2 mb-3">
                <?= Html::a(
                    'Semua Mendatang',
                    ['index2', 'dokter_id' => $selectedDokterId, 'layanan_id' => $selectedLayananId],
                    ['class' => 'btn btn-sm ' . ($tanggal === '' ? 'btn-primary' : 'btn-outline-secondary')],
                ) ?>
                <?= Html::a(
                    'Hari Ini',
                    ['index2', 'tanggal' => $today, 'dokter_id' => $selectedDokterId, 'layanan_id' => $selectedLayananId],
                    ['class' => 'btn btn-sm ' . ($tanggal === $today ? 'btn-primary' : 'btn-outline-secondary')],
                ) ?>
                <?= Html::a(
                    'Besok',
                    ['index2', 'tanggal' => $tomorrow, 'dokter_id' => $selectedDokterId, 'layanan_id' => $selectedLayananId],
                    ['class' => 'btn btn-sm ' . ($tanggal === $tomorrow ? 'btn-primary' : 'btn-outline-secondary')],
                ) ?>
                <?= Html::a(
                    'Lusa',
                    ['index2', 'tanggal' => $dayAfter, 'dokter_id' => $selectedDokterId, 'layanan_id' => $selectedLayananId],
                    ['class' => 'btn btn-sm ' . ($tanggal === $dayAfter ? 'btn-primary' : 'btn-outline-secondary')],
                ) ?>
            </div>

            <?= Html::beginForm(['index2'], 'get', ['class' => 'row g-2 align-items-end']) ?>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold" for="filter-tanggal">Tanggal Kunjungan</label>
                    <input class="form-control form-control-sm" type="date" id="filter-tanggal" name="tanggal" min="<?= Html::encode($today) ?>" value="<?= Html::encode($tanggal) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold" for="filter-layanan">Poli / Layanan</label>
                    <select class="form-select form-select-sm" id="filter-layanan" name="layanan_id">
                        <option value="">Semua Layanan</option>
                        <?php foreach ($layananList as $layanan): ?>
                            <option value="<?= (int) $layanan->id_layanan ?>" <?= (string) $layanan->id_layanan === (string) $selectedLayananId ? 'selected' : '' ?>>
                                <?= Html::encode(($layanan->poli->username_poli ?? 'Poli') . ' — ' . $layanan->username_layanan) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold" for="filter-dokter">Dokter Praktik</label>
                    <select class="form-select form-select-sm" id="filter-dokter" name="dokter_id">
                        <option value="">Semua Dokter</option>
                        <?php foreach ($dokterList as $dokter): ?>
                            <option value="<?= (int) $dokter->id_dokter ?>" <?= (string) $dokter->id_dokter === (string) $selectedDokterId ? 'selected' : '' ?>>
                                <?= Html::encode($dokter->labelLengkap) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <?= Html::submitButton('Terapkan', ['class' => 'btn btn-primary btn-sm']) ?>
                    <?= Html::a('Reset', ['index2'], ['class' => 'btn btn-outline-secondary btn-sm']) ?>
                </div>
            <?= Html::endForm() ?>
        </div>
    </div>

    <!-- Tabel Jadwal Dokter -->
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Dokter</th>
                    <th>Poli / Layanan</th>
                    <th>Tanggal</th>
                    <th>Jam Praktik</th>
                    <th>Kuota</th>
                    <th>Sisa Kuota</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($data === []): ?>
                    <tr>
                        <td colspan="8" class="text-center text-body-secondary py-4">
                            Tidak ada jadwal praktik aktif untuk filter yang dipilih.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($data as $jadwal): ?>
                        <?php
                        $sisa = $jadwal->getSisaKuota();
                        $penuh = $sisa <= 0;
                        ?>
                        <tr>
                            <td>
                                <div class="fw-semibold"><?= Html::encode($jadwal->dokter->user->username ?? 'Dokter') ?></div>
                                <div class="small text-body-secondary"><?= Html::encode($jadwal->dokter->spesialisasi ?: 'Dokter Umum') ?></div>
                            </td>
                            <td>
                                <div><?= Html::encode($jadwal->layanan->poli->username_poli ?? 'Poli') ?></div>
                                <div class="small text-body-secondary"><?= Html::encode($jadwal->layanan->username_layanan ?? '') ?></div>
                            </td>
                            <td><?= Html::encode(Yii::$app->formatter->asDate($jadwal->tanggal, 'php:d M Y')) ?></td>
                            <td><code><?= Html::encode(substr($jadwal->jam_mulai, 0, 5)) ?>–<?= Html::encode(substr($jadwal->jam_selesai, 0, 5)) ?> WIB</code></td>
                            <td><?= (int) $jadwal->kuota ?></td>
                            <td class="fw-bold"><?= $sisa ?></td>
                            <td>
                                <?php if ($penuh): ?>
                                    <span class="badge bg-danger">Penuh</span>
                                <?php else: ?>
                                    <span class="badge bg-success">Tersedia</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end text-nowrap">
                                <?= Html::a(
                                    '<i class="fa fa-eye"></i>',
                                    ['view', 'id' => $jadwal->id_jadwal],
                                    ['class' => 'btn btn-info btn-sm text-white', 'title' => 'Detail Jadwal'],
                                ) ?>
                                <?php if ($penuh): ?>
                                    <button type="button" class="btn btn-secondary btn-sm" disabled>Penuh</button>
                                <?php else: ?>
                                    <?= Html::a(
                                        'Pilih &amp; Reservasi',
                                        ['reservasi', 'id' => $jadwal->id_jadwal],
                                        ['class' => 'btn btn-primary btn-sm'],
                                    ) ?>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
