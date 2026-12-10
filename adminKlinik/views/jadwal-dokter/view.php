<?php

declare(strict_types=1);

use yii\helpers\Html;

/** @var yii\web\View $this */

$this->title = 'Detail Jadwal Dokter';
$this->params['breadcrumbs'][] = ['label' => 'Jadwal Dokter', 'url' => ['index2', 'tanggal' => $model->tanggal]];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="yai-card p-4"><h1 class="h3 fw-bold"><?= Html::encode($this->title) ?></h1><dl class="row mt-4"><dt class="col-sm-3">Dokter</dt><dd class="col-sm-9"><?= Html::encode($model->dokter->user->username ?? 'Dokter') ?></dd><dt class="col-sm-3">Poli / layanan</dt><dd class="col-sm-9"><?= Html::encode($model->layanan->poli->username_poli ?? 'Poli') ?> — <?= Html::encode($model->layanan->username_layanan ?? '') ?></dd><dt class="col-sm-3">Tanggal</dt><dd class="col-sm-9"><?= Yii::$app->formatter->asDate($model->tanggal, 'php:d M Y') ?></dd><dt class="col-sm-3">Jam</dt><dd class="col-sm-9"><?= Html::encode(substr($model->jam_mulai, 0, 5)) ?>–<?= Html::encode(substr($model->jam_selesai, 0, 5)) ?></dd><dt class="col-sm-3">Kuota tersisa</dt><dd class="col-sm-9"><?= $model->getSisaKuota() ?> / <?= (int) $model->kuota ?></dd></dl><?= Html::a('Kembali', ['index2', 'tanggal' => $model->tanggal], ['class' => 'btn btn-outline-secondary']) ?></div>
