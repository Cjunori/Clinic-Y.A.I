<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\Reservasi $model */
/** @var common\models\JadwalDokter[] $slots */
/** @var string $tanggal */

use yii\helpers\Html;

$this->title = 'Ubah Jadwal Reservasi ' . $model->kode_antrian;
$this->params['breadcrumbs'][] = ['label' => 'Portal', 'url' => ['antrean']];
$this->params['breadcrumbs'][] = ['label' => 'Antrean & Reservasi', 'url' => ['antrean']];
$this->params['breadcrumbs'][] = 'Ubah Jadwal';
?>
<div class="portal-ubah-jadwal">
    <h1><?= Html::encode($this->title) ?></h1>
    <p class="text-body-secondary small">
        Jadwal saat ini: <strong><?= Html::encode($model->jadwal->dokter->user->username ?? '-') ?></strong>
        (<?= Html::encode(Yii::$app->formatter->asDate($model->jadwal->tanggal ?? '', 'php:d M Y')) ?>,
        <?= Html::encode(substr((string) ($model->jadwal->jam_mulai ?? ''), 0, 5)) ?>–<?= Html::encode(substr((string) ($model->jadwal->jam_selesai ?? ''), 0, 5)) ?> WIB).
    </p>

    <div class="card mb-4">
        <div class="card-body">
            <?= Html::beginForm(['ubah-jadwal', 'id' => $model->id_reservasi], 'get', ['class' => 'row g-2 align-items-end']) ?>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold" for="filter-tanggal-reschedule">Filter Tanggal</label>
                    <input class="form-control form-control-sm" id="filter-tanggal-reschedule" type="date" name="tanggal" min="<?= date('Y-m-d') ?>" value="<?= Html::encode($tanggal) ?>">
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <?= Html::submitButton('Tampilkan Slot', ['class' => 'btn btn-primary btn-sm']) ?>
                    <?= Html::a('Semua Tanggal', ['ubah-jadwal', 'id' => $model->id_reservasi], ['class' => 'btn btn-outline-secondary btn-sm']) ?>
                </div>
            <?= Html::endForm() ?>
        </div>
    </div>

    <div class="card">
        <div class="card-header fw-bold">Pilih Slot Jadwal Pengganti</div>
        <div class="card-body">
            <?= Html::beginForm(['ubah-jadwal', 'id' => $model->id_reservasi], 'post') ?>
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="select-jadwal">Slot Jam Praktik Tersedia</label>
                    <select class="form-select" id="select-jadwal" name="id_jadwal" required>
                        <option value="">-- Pilih Slot Jadwal Baru --</option>
                        <?php foreach ($slots as $slot): ?>
                            <?php $sisa = $slot->getSisaKuota(); ?>
                            <?php if ($sisa > 0 || (int) $slot->id_jadwal === (int) $model->id_jadwal): ?>
                                <option value="<?= (int) $slot->id_jadwal ?>" <?= (int) $slot->id_jadwal === (int) $model->id_jadwal ? 'selected' : '' ?>>
                                    <?= Html::encode(
                                        Yii::$app->formatter->asDate($slot->tanggal, 'php:d M Y')
                                        . ' | ' . substr($slot->jam_mulai, 0, 5) . '–' . substr($slot->jam_selesai, 0, 5)
                                        . ' | ' . ($slot->dokter->user->username ?? 'Dokter')
                                        . ' (' . ($slot->layanan->poli->username_poli ?? 'Poli') . ')'
                                        . ' — Sisa kuota: ' . $sisa
                                    ) ?>
                                </option>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold" for="input-keluhan">Keluhan (opsional)</label>
                    <?= Html::textarea('keluhan', (string) $model->keluhan, [
                        'id' => 'input-keluhan',
                        'rows' => 3,
                        'class' => 'form-control',
                    ]) ?>
                </div>

                <div class="d-flex gap-2">
                    <?= Html::submitButton('Simpan Perubahan Jadwal', ['class' => 'btn btn-success']) ?>
                    <?= Html::a('Batal', ['antrean'], ['class' => 'btn btn-outline-secondary']) ?>
                </div>
            <?= Html::endForm() ?>
        </div>
    </div>
</div>
