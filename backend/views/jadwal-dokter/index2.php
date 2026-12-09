<?php

declare(strict_types=1);

use common\models\JadwalDokter;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\JadwalDokter[] $data */
/** @var common\models\Dokter[] $dokterList */
/** @var string $selectedDokterId */
/** @var string $selectedHari */

$this->title = 'Kelola Jadwal Dokter';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="jadwal-dokter-index">

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div>
            <h1 class="h3 fw-bold mb-1"><?= Html::encode($this->title) ?></h1>
            <p class="text-body-secondary small mb-0">
                Tambah, ubah, aktifkan/nonaktifkan, atau hapus slot jadwal praktik dokter Y.A.I KLINIK.
            </p>
        </div>
        <div class="d-flex gap-2">
            <?= Html::a('<i class="fa-regular fa-eye me-1"></i> Lihat Jadwal', ['lihat'], ['class' => 'btn btn-outline-primary']) ?>
            <?= Html::a('<i class="fa-solid fa-plus me-1"></i> Tambah Jadwal', ['create'], ['class' => 'btn btn-success']) ?>
        </div>
    </div>

    <!-- Filter -->
    <div class="yai-card p-3 mb-4">
        <?= Html::beginForm(['index2'], 'get', ['class' => 'row g-2 align-items-end']) ?>
            <div class="col-md-5">
                <label for="filter-dokter" class="form-label small fw-semibold mb-1">Filter Dokter</label>
                <select id="filter-dokter" name="dokter_id" class="form-select form-select-sm">
                    <option value="">-- Semua Dokter --</option>
                    <?php foreach ($dokterList as $dokter): ?>
                        <option value="<?= $dokter->id ?>" <?= (string) $dokter->id === (string) $selectedDokterId ? 'selected' : '' ?>>
                            <?= Html::encode($dokter->getLabelLengkap()) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label for="filter-hari" class="form-label small fw-semibold mb-1">Filter Hari Praktik</label>
                <select id="filter-hari" name="hari" class="form-select form-select-sm">
                    <option value="">-- Semua Hari --</option>
                    <?php foreach (JadwalDokter::hariList() as $kodeHari => $namaHari): ?>
                        <option value="<?= $kodeHari ?>" <?= (string) $kodeHari === (string) $selectedHari ? 'selected' : '' ?>>
                            <?= Html::encode($namaHari) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <?= Html::submitButton('Terapkan', ['class' => 'btn btn-yai-primary btn-sm']) ?>
                <?= Html::a('Reset', ['index2'], ['class' => 'btn btn-outline-secondary btn-sm']) ?>
            </div>
        <?= Html::endForm() ?>
    </div>

    <!-- Tabel Jadwal -->
    <div class="yai-card p-3 p-md-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Hari</th>
                        <th>Dokter</th>
                        <th>Poli</th>
                        <th>Slot Jam (WIB)</th>
                        <th>Kuota</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($data)): ?>
                        <tr>
                            <td colspan="8" class="text-center text-body-secondary py-4">
                                Belum ada data jadwal dokter yang sesuai dengan filter.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($data as $jadwal): ?>
                            <tr>
                                <td><?= $jadwal->id ?></td>
                                <td class="fw-semibold"><?= Html::encode($jadwal->getNamaHari()) ?></td>
                                <td><?= Html::encode($jadwal->dokter->pengguna->nama ?? 'N/A') ?></td>
                                <td class="text-body-secondary"><?= Html::encode($jadwal->dokter->poli ?? 'N/A') ?></td>
                                <td><code><?= Html::encode($jadwal->jam_slot) ?></code></td>
                                <td><?= $jadwal->kuota ?> pasien</td>
                                <td>
                                    <?php if ($jadwal->aktif): ?>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">Aktif</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Nonaktif</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end text-nowrap">
                                    <?= Html::a(
                                        '<i class="fa fa-pencil"></i>',
                                        ['update', 'id' => $jadwal->id],
                                        ['class' => 'btn btn-primary btn-sm', 'title' => 'Ubah'],
                                    ) ?>
                                    <?= Html::a(
                                        $jadwal->aktif ? '<i class="fa fa-ban"></i>' : '<i class="fa fa-check"></i>',
                                        ['toggle-aktif', 'id' => $jadwal->id],
                                        [
                                            'class' => $jadwal->aktif ? 'btn btn-warning btn-sm' : 'btn btn-success btn-sm',
                                            'title' => $jadwal->aktif ? 'Nonaktifkan' : 'Aktifkan',
                                            'data' => ['method' => 'post'],
                                        ],
                                    ) ?>
                                    <?= Html::a(
                                        '<i class="fa fa-eye"></i>',
                                        ['view', 'id' => $jadwal->id],
                                        ['class' => 'btn btn-info btn-sm text-white', 'title' => 'Detail'],
                                    ) ?>
                                    <?= Html::a(
                                        '<i class="fa fa-trash"></i>',
                                        ['delete', 'id' => $jadwal->id],
                                        [
                                            'class' => 'btn btn-danger btn-sm',
                                            'title' => 'Hapus',
                                            'data' => [
                                                'confirm' => 'Apakah Anda yakin ingin menghapus jadwal dokter ini?',
                                                'method' => 'post',
                                            ],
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
