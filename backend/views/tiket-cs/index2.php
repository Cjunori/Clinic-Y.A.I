<?php

declare(strict_types=1);

use common\models\TiketCs;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\TiketCs[] $data */
/** @var string $selectedStatus */

$this->title = 'Tiket Customer Service';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="tiket-cs-index">

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Kotak Masuk Layanan Pelanggan</h1>
            <p class="text-body-secondary small mb-0">
                Kelola pertanyaan, keluhan, dan permintaan informasi dari pasien melalui halaman Customer Service.
            </p>
        </div>

        <div class="btn-group btn-group-sm" role="group" aria-label="Filter status tiket">
            <?= Html::a('Semua', ['index2'], [
                'class' => 'btn ' . ($selectedStatus === '' ? 'btn-yai-primary' : 'btn-outline-secondary'),
            ]) ?>
            <?php foreach (TiketCs::statusList() as $kode => $label): ?>
                <?= Html::a($label, ['index2', 'status' => $kode], [
                    'class' => 'btn ' . ($selectedStatus === $kode ? 'btn-yai-primary' : 'btn-outline-secondary'),
                ]) ?>
            <?php endforeach; ?>
        </div>
    </div>

    <?php if (empty($data)): ?>
        <div class="yai-card p-5 text-center text-body-secondary">
            Tidak ada tiket Customer Service untuk status ini.
        </div>
    <?php else: ?>
        <div class="d-flex flex-column gap-3">
            <?php foreach ($data as $tiket): ?>
                <div class="yai-card p-4">
                    <div class="d-flex flex-wrap align-items-start justify-content-between gap-2 mb-2">
                        <div>
                            <span class="fw-bold"><?= Html::encode($tiket->nama) ?></span>
                            <span class="text-body-secondary small ms-2">
                                (<?= Html::encode($tiket->email) ?>
                                <?= $tiket->no_hp ? ' · ' . Html::encode($tiket->no_hp) : '' ?>
                                · <?= Html::encode($tiket->kategori) ?>)
                            </span>
                            <div class="text-body-secondary small mt-1">
                                Masuk: <?= Html::encode($tiket->created_at) ?>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge <?= $tiket->getBadgeClass() ?> px-2 py-1">
                                <?= Html::encode($tiket->status) ?>
                            </span>
                            <?= Html::a(
                                '<i class="fa fa-eye"></i>',
                                ['view', 'id' => $tiket->id],
                                ['class' => 'btn btn-info btn-sm text-white', 'title' => 'Detail Tiket'],
                            ) ?>
                            <?= Html::a(
                                '<i class="fa fa-trash"></i>',
                                ['delete', 'id' => $tiket->id],
                                [
                                    'class' => 'btn btn-danger btn-sm',
                                    'title' => 'Hapus Tiket',
                                    'data' => [
                                        'confirm' => 'Apakah Anda yakin ingin menghapus tiket CS ini?',
                                        'method' => 'post',
                                    ],
                                ],
                            ) ?>
                        </div>
                    </div>

                    <p class="mb-3"><?= nl2br(Html::encode($tiket->pesan)) ?></p>

                    <?= Html::beginForm(['balas', 'id' => $tiket->id], 'post', ['class' => 'row g-2 align-items-center']) ?>
                        <div class="col-md-7">
                            <input
                                type="text"
                                name="balasan"
                                value="<?= Html::encode($tiket->balasan) ?>"
                                placeholder="Tulis balasan petugas / Admin Klinik..."
                                class="form-control form-control-sm"
                            >
                        </div>
                        <div class="col-md-2">
                            <select name="status" class="form-select form-select-sm">
                                <?php foreach (TiketCs::statusList() as $kode => $label): ?>
                                    <option value="<?= Html::encode($kode) ?>" <?= $kode === TiketCs::STATUS_SELESAI ? 'selected' : '' ?>>
                                        <?= Html::encode($label) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3 d-grid">
                            <?= Html::submitButton('Simpan &amp; Tandai Selesai', ['class' => 'btn btn-yai-primary btn-sm']) ?>
                        </div>
                    <?= Html::endForm() ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</div>
