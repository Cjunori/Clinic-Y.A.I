<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\TiketCs $model */

use common\models\TiketCs;
use yii\helpers\Html;

$this->title = 'Tiket ' . $model->kode_tiket;
$this->params['breadcrumbs'][] = ['label' => 'Customer Service', 'url' => ['index2']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="customer-service-view">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h1 class="h3 fw-bold mb-1"><?= Html::encode($model->subjek ?: $model->kode_tiket) ?></h1>
            <div class="small text-body-secondary">
                Kode: <code><?= Html::encode($model->kode_tiket) ?></code>
                · Kategori: <?= Html::encode($model->kategori) ?>
                · Status: <span class="badge <?= $model->getBadgeClass() ?>"><?= Html::encode(TiketCs::statusList()[$model->status] ?? $model->status) ?></span>
            </div>
        </div>
        <?= Html::a('Kembali', ['index2'], ['class' => 'btn btn-outline-secondary btn-sm']) ?>
    </div>

    <div class="card mb-4">
        <div class="card-header fw-bold">Percakapan Tiket</div>
        <div class="card-body">
            <?php if ($model->pesan === []): ?>
                <p class="text-body-secondary mb-0">Belum ada pesan pada tiket ini.</p>
            <?php else: ?>
                <div class="d-flex flex-column gap-3">
                    <?php foreach ($model->pesan as $msg): ?>
                        <?php $isMine = (int) $msg->id_pengguna === (int) Yii::$app->user->id; ?>
                        <div class="p-3 rounded-3 border <?= $isMine ? 'bg-body-tertiary' : 'border-primary' ?>">
                            <div class="small text-body-secondary mb-1">
                                <strong><?= Html::encode($msg->user->username ?? 'Pengguna') ?></strong>
                                <?php if (!$isMine): ?>
                                    <span class="badge bg-primary ms-1">Admin Klinik</span>
                                <?php endif; ?>
                                · <?= Html::encode(Yii::$app->formatter->asDatetime($msg->dibuat_pada, 'php:d M Y, H:i')) ?>
                            </div>
                            <div><?= nl2br(Html::encode($msg->pesan)) ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="card">
        <div class="card-header fw-bold">Kirim Pesan Lanjutan</div>
        <div class="card-body">
            <?= Html::beginForm(['balas', 'id' => $model->id_tiket], 'post') ?>
                <div class="mb-3">
                    <?= Html::textarea('pesan', '', [
                        'rows' => 3,
                        'class' => 'form-control',
                        'placeholder' => 'Tulis pesan lanjutan untuk Admin Klinik...',
                        'required' => true,
                    ]) ?>
                </div>
                <?= Html::submitButton('Kirim Pesan', ['class' => 'btn btn-primary']) ?>
            <?= Html::endForm() ?>
        </div>
    </div>
</div>
