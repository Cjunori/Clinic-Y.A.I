<?php

declare(strict_types=1);

use common\models\Dokter;
use common\models\JadwalDokter;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var JadwalDokter[] $data */
/** @var Dokter $dokter */
/** @var string $tanggal */
/** @var bool $semua */

$this->title = 'Jadwal Praktik Saya';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="jadwal-dokter-index">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div>
            <h1 class="h3 fw-bold mb-1"><?= Html::encode($this->title) ?></h1>
            <p class="text-body-secondary small mb-0">
                Tambah dan kelola jadwal praktik pribadi <?= Html::encode($dokter->user->username ?? 'Dokter') ?>.
            </p>
        </div>
        <div class="d-flex gap-2">
            <?= Html::a('Lihat Jadwal Aktif', ['lihat', 'tanggal' => $tanggal ?: date('Y-m-d')], ['class' => 'btn btn-outline-primary btn-sm']) ?>
            <?= Html::a('<i class="fa-solid fa-plus me-1"></i> Tambah Jadwal', ['create'], ['class' => 'btn btn-success btn-sm']) ?>
        </div>
    </div>

    <div class="yai-card p-3 mb-4">
        <?= Html::beginForm(['index2'], 'get', ['class' => 'row g-2 align-items-end']) ?>
            <div class="col-md-4">
                <label class="form-label small fw-semibold" for="filter-tanggal">Tanggal praktik</label>
                <input
                    class="form-control form-control-sm"
                    type="date"
                    id="filter-tanggal"
                    name="tanggal"
                    value="<?= Html::encode($tanggal) ?>"
                >
            </div>
            <div class="col-md-8 d-flex flex-wrap gap-2">
                <?= Html::submitButton('Terapkan', ['class' => 'btn btn-yai-primary btn-sm']) ?>
                <?= Html::a(
                    'Semua Jadwal',
                    ['index2', 'semua' => '1'],
                    ['class' => 'btn btn-sm ' . ($semua ? 'btn-primary' : 'btn-outline-primary')],
                ) ?>
                <?= Html::a(
                    'Hari Ini',
                    ['index2', 'tanggal' => date('Y-m-d')],
                    ['class' => 'btn btn-outline-secondary btn-sm'],
                ) ?>
            </div>
        <?= Html::endForm() ?>
    </div>

    <div class="yai-card p-3 p-md-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Poli / Layanan</th>
                        <th>Tanggal</th>
                        <th>Jam Praktik</th>
                        <th>Kuota</th>
                        <th>Tersisa</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($data === []): ?>
                        <tr>
                            <td colspan="7" class="text-center text-body-secondary py-4">
                                Belum ada slot jadwal praktik untuk filter ini.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($data as $jadwal): ?>
                            <tr>
                                <td>
                                    <div class="fw-semibold"><?= Html::encode($jadwal->layanan->poli->nama_poli ?? 'Poli') ?></div>
                                    <div class="small text-body-secondary"><?= Html::encode($jadwal->layanan->nama_layanan ?? '') ?></div>
                                </td>
                                <td><?= Yii::$app->formatter->asDate($jadwal->tanggal, 'php:d M Y') ?></td>
                                <td><code><?= Html::encode(substr($jadwal->jam_mulai, 0, 5)) ?>–<?= Html::encode(substr($jadwal->jam_selesai, 0, 5)) ?></code></td>
                                <td><?= (int) $jadwal->kuota ?> pasien</td>
                                <td class="fw-bold"><?= $jadwal->getSisaKuota() ?></td>
                                <td>
                                    <span class="badge <?= $jadwal->aktif ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' ?>">
                                        <?= $jadwal->aktif ? 'Aktif' : 'Nonaktif' ?>
                                    </span>
                                </td>
                                <td class="text-end text-nowrap">
                                    <?= Html::a('Ubah', ['update', 'id' => $jadwal->id_jadwal], ['class' => 'btn btn-primary btn-sm']) ?>
                                    <?= Html::a(
                                        $jadwal->aktif ? 'Nonaktifkan' : 'Aktifkan',
                                        ['toggle-aktif', 'id' => $jadwal->id_jadwal],
                                        [
                                            'class' => 'btn btn-outline-warning btn-sm ms-1',
                                            'data' => ['method' => 'post'],
                                        ],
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
