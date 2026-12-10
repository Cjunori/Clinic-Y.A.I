<?php

declare(strict_types=1);

use common\adminKlinikModels\TiketCs;
use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var TiketCs $model */

$this->title = 'Tiket ' . $model->kode_tiket;
$this->params['breadcrumbs'][] = ['label' => 'Tiket Customer Service', 'url' => ['index2']];
$this->params['breadcrumbs'][] = $this->title;
$patient = $model->pasien;
$user = $patient?->user;
?>
<div class="tiket-cs-view">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <h1 class="h3 fw-bold mb-0"><?= Html::encode($this->title) ?></h1>
        <?= Html::a('Kembali', ['index2'], ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <div class="yai-card p-4 mb-4">
        <?= DetailView::widget([
            'model' => $model,
            'attributes' => [
                'kode_tiket',
                ['label' => 'Nama pasien', 'value' => $user->username ?? ('Pasien ' . $model->nik)],
                ['label' => 'Email', 'value' => $user->email ?? '—'],
                ['label' => 'No. telepon', 'value' => $patient->no_telp ?? '—'],
                'nik',
                'kategori',
                'subjek',
                ['attribute' => 'status', 'value' => TiketCs::statusList()[$model->status] ?? $model->status],
                'dibuat_pada:datetime',
            ],
        ]) ?>
    </div>

    <div class="yai-card p-4 mb-4">
        <h2 class="h5 fw-bold mb-3">Percakapan</h2>
        <?php if ($model->pesan === []): ?>
            <p class="text-body-secondary mb-0">Belum ada pesan.</p>
        <?php else: ?>
            <?php foreach ($model->pesan as $message): ?>
                <div class="border-bottom py-3">
                    <div class="small text-body-secondary mb-1">
                        <?= Html::encode($message->user->username ?? 'Pengguna') ?>
                        · <?= Yii::$app->formatter->asDatetime($message->dibuat_pada, 'php:d M Y, H:i') ?>
                    </div>
                    <div><?= nl2br(Html::encode($message->pesan)) ?></div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <div class="yai-card p-4">
        <h2 class="h5 fw-bold mb-3">Balas tiket</h2>
        <?= Html::beginForm(['balas', 'id' => $model->id_tiket], 'post') ?>
            <?= Html::textarea('balasan', '', ['rows' => 4, 'class' => 'form-control mb-3', 'placeholder' => 'Tulis balasan untuk pasien…', 'required' => true]) ?>
            <?= Html::dropDownList('status', $model->status, TiketCs::statusList(), ['class' => 'form-select mb-3']) ?>
            <?= Html::submitButton('Kirim balasan', ['class' => 'btn btn-yai-primary']) ?>
        <?= Html::endForm() ?>
    </div>
</div>