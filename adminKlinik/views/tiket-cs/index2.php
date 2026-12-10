<?php

declare(strict_types=1);

use common\adminKlinikModels\TiketCs;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var TiketCs[] $data */
/** @var string $selectedStatus */

$this->title = 'Tiket Customer Service';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="tiket-cs-index">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Kotak Masuk Layanan Pelanggan</h1>
            <p class="text-body-secondary small mb-0">Pantau tiket pasien dan tindak lanjuti percakapannya.</p>
        </div>
        <div class="btn-group btn-group-sm" role="group" aria-label="Filter status tiket">
            <?= Html::a('Semua', ['index2'], [
                'class' => 'btn ' . ($selectedStatus === '' ? 'btn-yai-primary' : 'btn-outline-secondary'),
            ]) ?>
            <?php foreach (TiketCs::statusList() as $code => $label): ?>
                <?= Html::a($label, ['index2', 'status' => $code], [
                    'class' => 'btn ' . ($selectedStatus === $code ? 'btn-yai-primary' : 'btn-outline-secondary'),
                ]) ?>
            <?php endforeach; ?>
        </div>
    </div>

    <?php if ($data === []): ?>
        <div class="yai-card p-5 text-center text-body-secondary">Tidak ada tiket Customer Service untuk status ini.</div>
    <?php else: ?>
        <div class="d-flex flex-column gap-3">
            <?php foreach ($data as $ticket): ?>
                <?php $patient = $ticket->pasien; $user = $patient?->user; ?>
                <article class="yai-card p-4">
                    <div class="d-flex flex-wrap align-items-start justify-content-between gap-2 mb-2">
                        <div>
                            <span class="fw-bold"><?= Html::encode($user->username ?? ('Pasien ' . $ticket->nik)) ?></span>
                            <span class="text-body-secondary small ms-2">
                                <?= Html::encode($user->email ?? '') ?>
                                <?= $patient?->no_telp ? ' · ' . Html::encode($patient->no_telp) : '' ?>
                                · <?= Html::encode($ticket->kategori) ?>
                            </span>
                            <div class="text-body-secondary small mt-1">
                                <?= Html::encode($ticket->kode_tiket) ?>
                                · Masuk <?= Yii::$app->formatter->asDatetime($ticket->dibuat_pada, 'php:d M Y, H:i') ?>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge <?= $ticket->getBadgeClass() ?> px-2 py-1"><?= Html::encode(TiketCs::statusList()[$ticket->status] ?? $ticket->status) ?></span>
                            <?= Html::a('Detail', ['view', 'id' => $ticket->id_tiket], ['class' => 'btn btn-outline-secondary btn-sm']) ?>
                            <?= Html::a('Hapus', ['delete', 'id' => $ticket->id_tiket], [
                                'class' => 'btn btn-outline-danger btn-sm',
                                'data' => ['confirm' => 'Hapus tiket ini beserta seluruh percakapannya?', 'method' => 'post'],
                            ]) ?>
                        </div>
                    </div>

                    <?php if ($ticket->subjek): ?><h2 class="h6 fw-bold mt-3 mb-2"><?= Html::encode($ticket->subjek) ?></h2><?php endif; ?>
                    <div class="ticket-thread border rounded p-3 mb-3">
                        <?php if ($ticket->pesan === []): ?>
                            <p class="text-body-secondary small mb-0">Belum ada pesan pada tiket ini.</p>
                        <?php else: ?>
                            <?php foreach ($ticket->pesan as $message): ?>
                                <div class="<?= (int) $message->id_pengguna === (int) Yii::$app->user->id ? 'text-primary' : '' ?> mb-2">
                                    <div class="small text-body-secondary">
                                        <?= Html::encode($message->user->username ?? 'Pengguna') ?>
                                        · <?= Yii::$app->formatter->asDatetime($message->dibuat_pada, 'php:d M Y, H:i') ?>
                                    </div>
                                    <div><?= nl2br(Html::encode($message->pesan)) ?></div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>

                    <?= Html::beginForm(['balas', 'id' => $ticket->id_tiket], 'post', ['class' => 'row g-2 align-items-start']) ?>
                        <div class="col-md-7">
                            <?= Html::textarea('balasan', '', ['rows' => 2, 'placeholder' => 'Tulis balasan untuk pasien…', 'class' => 'form-control form-control-sm', 'required' => true]) ?>
                        </div>
                        <div class="col-md-2">
                            <?= Html::dropDownList('status', $ticket->status, TiketCs::statusList(), ['class' => 'form-select form-select-sm', 'aria-label' => 'Status tiket']) ?>
                        </div>
                        <div class="col-md-3 d-grid">
                            <?= Html::submitButton('Kirim balasan', ['class' => 'btn btn-yai-primary btn-sm']) ?>
                        </div>
                    <?= Html::endForm() ?>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>