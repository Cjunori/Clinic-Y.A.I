<?php

declare(strict_types=1);

use common\models\Dokter;
use common\models\Reservasi;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var Reservasi[] $data */
/** @var Dokter $dokter */
/** @var string $tanggal */
/** @var bool $semua */
/** @var string $q */

$this->title = 'Daftar Konsultasi Pasien';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="dokter-konsultasi-index">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div>
            <h1 class="h3 fw-bold mb-1"><?= Html::encode($this->title) ?></h1>
            <p class="text-body-secondary small mb-0">
                Panggil pasien yang sudah check-in dan catat hasil pemeriksaan ke rekam medis
                (<?= Html::encode($dokter->user->username ?? 'Dokter') ?>).
            </p>
        </div>
    </div>

    <div class="yai-card p-3 mb-4">
        <?= Html::beginForm(['index2'], 'get', ['class' => 'row g-2 align-items-end']) ?>
            <div class="col-md-3">
                <label class="form-label small fw-semibold" for="filter-tanggal">Tanggal konsultasi</label>
                <input
                    class="form-control form-control-sm"
                    type="date"
                    id="filter-tanggal"
                    name="tanggal"
                    value="<?= Html::encode($tanggal) ?>"
                >
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold" for="filter-q">Cari nama / nomor antrean</label>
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
                <?= Html::submitButton('Terapkan', ['class' => 'btn btn-yai-primary btn-sm']) ?>
                <?= Html::a(
                    'Semua Tanggal',
                    ['index2', 'semua' => '1', 'q' => $q !== '' ? $q : null],
                    ['class' => 'btn btn-sm ' . ($semua ? 'btn-primary' : 'btn-outline-primary')],
                ) ?>
                <?= Html::a('Hari Ini', ['index2'], ['class' => 'btn btn-outline-secondary btn-sm']) ?>
            </div>
        <?= Html::endForm() ?>
    </div>

    <div class="yai-card p-3 p-md-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Antrean</th>
                        <th>Pasien &amp; Keluhan</th>
                        <th>Jam Slot</th>
                        <th>Status</th>
                        <th class="text-end">Aksi Dokter</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($data === []): ?>
                        <tr>
                            <td colspan="5" class="text-center text-body-secondary py-4">
                                Tidak ada pasien terjadwal untuk tanggal ini.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($data as $item): ?>
                            <?php
                            $jadwal = $item->jadwal;
                            $pasien = $item->pasien;
                            $namaPasien = $pasien !== null ? $pasien->getNamaLengkap() : ('Pasien #' . $item->nik);
                            $jamSlot = $jadwal !== null
                                ? substr($jadwal->jam_mulai, 0, 5) . '–' . substr($jadwal->jam_selesai, 0, 5)
                                : '-';
                            $sudahDiperiksa = $item->rekamMedisUtama !== null;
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
                                        · <?= Html::encode($item->keluhan ?: 'Tidak ada keluhan tertulis') ?>
                                    </div>
                                </td>
                                <td>
                                    <div><?= $jadwal !== null ? Yii::$app->formatter->asDate($jadwal->tanggal, 'php:d M Y') : '-' ?></div>
                                    <div class="small text-body-secondary">
                                        <code><?= Html::encode($jamSlot) ?></code>
                                        · <?= Html::encode($jadwal?->layanan?->nama_layanan ?? '') ?>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge <?= $item->getBadgeClass() ?> px-2 py-1">
                                        <?= Html::encode($item->getStatusLabel()) ?>
                                    </span>
                                </td>
                                <td class="text-end text-nowrap">
                                    <?php if ($item->status === Reservasi::STATUS_MENUNGGU): ?>
                                        <?= Html::a(
                                            'Panggil Periksa',
                                            [
                                                'panggil',
                                                'id' => $item->id_reservasi,
                                                'tanggal' => $semua ? null : $tanggal,
                                                'semua' => $semua ? '1' : null,
                                            ],
                                            [
                                                'class' => 'btn btn-info btn-sm text-white',
                                                'data' => ['method' => 'post'],
                                            ],
                                        ) ?>
                                    <?php endif; ?>

                                    <?php if (!in_array($item->status, [Reservasi::STATUS_BATAL, Reservasi::STATUS_TIDAK_HADIR], true)): ?>
                                        <?= Html::a(
                                            $sudahDiperiksa ? 'Lihat / Edit Hasil' : 'Catat Pemeriksaan',
                                            ['periksa', 'id' => $item->id_reservasi],
                                            ['class' => 'btn btn-yai-primary btn-sm ms-1'],
                                        ) ?>
                                    <?php endif; ?>

                                    <?= Html::a(
                                        'Detail',
                                        ['view', 'id' => $item->id_reservasi],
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
</div>
