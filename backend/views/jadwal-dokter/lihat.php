<?php

declare(strict_types=1);

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\JadwalDokter[] $data */
/** @var string $tanggal */
/** @var int $hari */
/** @var string $namaHari */
/** @var common\models\Dokter[] $dokterList */
/** @var string $selectedDokterId */

$this->title = 'Lihat Jadwal Dokter';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="jadwal-dokter-lihat">

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div>
            <h1 class="h3 fw-bold mb-1"><?= Html::encode($this->title) ?></h1>
            <p class="text-body-secondary small mb-0">
                Pantau jadwal praktik dokter beserta keterisian dan sisa kuota untuk tanggal
                <strong><?= Html::encode($tanggal) ?> (<?= Html::encode($namaHari) ?>)</strong>.
            </p>
        </div>
        <div>
            <?= Html::a('<i class="fa-solid fa-sliders me-1"></i> Kelola Jadwal', ['index2'], ['class' => 'btn btn-yai-primary']) ?>
        </div>
    </div>

    <!-- Filter Tanggal & Dokter -->
    <div class="yai-card p-3 mb-4">
        <?= Html::beginForm(['lihat'], 'get', ['class' => 'row g-2 align-items-end']) ?>
            <div class="col-md-4">
                <label for="lihat-tanggal" class="form-label small fw-semibold mb-1">Tanggal Praktik</label>
                <input id="lihat-tanggal" type="date" name="tanggal" value="<?= Html::encode($tanggal) ?>" class="form-control form-control-sm">
            </div>
            <div class="col-md-5">
                <label for="lihat-dokter" class="form-label small fw-semibold mb-1">Dokter</label>
                <select id="lihat-dokter" name="dokter_id" class="form-select form-select-sm">
                    <option value="">-- Semua Dokter --</option>
                    <?php foreach ($dokterList as $dokter): ?>
                        <option value="<?= $dokter->id ?>" <?= (string) $dokter->id === (string) $selectedDokterId ? 'selected' : '' ?>>
                            <?= Html::encode($dokter->getLabelLengkap()) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <?= Html::submitButton('Tampilkan', ['class' => 'btn btn-yai-primary btn-sm']) ?>
                <?= Html::a('Hari Ini', ['lihat'], ['class' => 'btn btn-outline-secondary btn-sm']) ?>
            </div>
        <?= Html::endForm() ?>
    </div>

    <!-- Daftar Jadwal & Kuota -->
    <div class="yai-card p-3 p-md-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Dokter</th>
                        <th>Spesialisasi &amp; Poli</th>
                        <th>Hari</th>
                        <th>Slot Jam (WIB)</th>
                        <th class="text-center">Kuota</th>
                        <th class="text-center">Terisi</th>
                        <th class="text-center">Sisa Kuota</th>
                        <th>Status</th>
                        <th class="text-end">Detail</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($data)): ?>
                        <tr>
                            <td colspan="9" class="text-center text-body-secondary py-4">
                                Tidak ada jadwal praktik dokter untuk hari <?= Html::encode($namaHari) ?>.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($data as $jadwal): ?>
                            <?php
                            $terisi = $jadwal->getTerisi($tanggal);
                            $sisa = $jadwal->getSisaKuota($tanggal);
                            $penuh = $sisa <= 0;
                            ?>
                            <tr>
                                <td class="fw-semibold"><?= Html::encode($jadwal->dokter->pengguna->nama ?? 'N/A') ?></td>
                                <td>
                                    <div class="small fw-medium"><?= Html::encode($jadwal->dokter->poli ?? 'N/A') ?></div>
                                    <div class="small text-body-secondary"><?= Html::encode($jadwal->dokter->spesialisasi ?? '') ?></div>
                                </td>
                                <td><?= Html::encode($jadwal->getNamaHari()) ?></td>
                                <td><code><?= Html::encode($jadwal->jam_slot) ?></code></td>
                                <td class="text-center"><?= $jadwal->kuota ?></td>
                                <td class="text-center"><?= $terisi ?></td>
                                <td class="text-center fw-bold"><?= $sisa ?></td>
                                <td>
                                    <?php if (!$jadwal->aktif): ?>
                                        <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">Nonaktif</span>
                                    <?php elseif ($penuh): ?>
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Penuh</span>
                                    <?php else: ?>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">Tersedia</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end">
                                    <?= Html::a(
                                        '<i class="fa fa-eye"></i>',
                                        ['view', 'id' => $jadwal->id],
                                        ['class' => 'btn btn-info btn-sm text-white', 'title' => 'Detail Jadwal'],
                                    ) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
