<?php

declare(strict_types=1);

use common\models\Dokter;
use common\models\JadwalDokter;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var JadwalDokter[] $data */
/** @var Dokter $dokter */
/** @var string $tanggal */

$this->title = 'Lihat Jadwal Praktik Aktif';
$this->params['breadcrumbs'][] = ['label' => 'Jadwal Praktik Saya', 'url' => ['index2']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="jadwal-dokter-lihat">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div>
            <h1 class="h3 fw-bold mb-1"><?= Html::encode($this->title) ?></h1>
            <p class="text-body-secondary small mb-0">
                Jadwal aktif dan sisa kuota <?= Html::encode($dokter->user->username ?? 'Dokter') ?>
                untuk tanggal <?= Html::encode(Yii::$app->formatter->asDate($tanggal, 'php:d M Y')) ?>.
            </p>
        </div>
        <?= Html::a('Kelola Jadwal', ['index2', 'tanggal' => $tanggal], ['class' => 'btn btn-yai-primary btn-sm']) ?>
    </div>

    <div class="yai-card p-3 mb-4">
        <?= Html::beginForm(['lihat'], 'get', ['class' => 'row g-2 align-items-end']) ?>
            <div class="col-md-4">
                <label class="form-label small fw-semibold" for="lihat-tanggal">Tanggal praktik</label>
                <input class="form-control form-control-sm" id="lihat-tanggal" type="date" name="tanggal" value="<?= Html::encode($tanggal) ?>">
            </div>
            <div class="col-md-4">
                <?= Html::submitButton('Tampilkan', ['class' => 'btn btn-yai-primary btn-sm']) ?>
            </div>
        <?= Html::endForm() ?>
    </div>

    <div class="yai-card p-3 p-md-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Poli / Layanan</th>
                        <th>Jam Praktik</th>
                        <th>Kuota</th>
                        <th>Terisi</th>
                        <th>Sisa</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($data === []): ?>
                        <tr>
                            <td colspan="6" class="text-center text-body-secondary py-4">
                                Tidak ada jadwal aktif pada tanggal ini.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($data as $jadwal): ?>
                            <tr>
                                <td>
                                    <?= Html::encode($jadwal->layanan->poli->nama_poli ?? 'Poli') ?>
                                    <div class="small text-body-secondary"><?= Html::encode($jadwal->layanan->nama_layanan ?? '') ?></div>
                                </td>
                                <td><code><?= Html::encode(substr($jadwal->jam_mulai, 0, 5)) ?>–<?= Html::encode(substr($jadwal->jam_selesai, 0, 5)) ?></code></td>
                                <td><?= (int) $jadwal->kuota ?></td>
                                <td><?= $jadwal->getTerisi() ?></td>
                                <td class="fw-bold"><?= $jadwal->getSisaKuota() ?></td>
                                <td><?= $jadwal->getSisaKuota() ? 'Tersedia' : 'Penuh' ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
