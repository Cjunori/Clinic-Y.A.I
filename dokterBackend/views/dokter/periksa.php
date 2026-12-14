<?php

declare(strict_types=1);

use common\models\Reservasi;
use dokterBackend\models\PemeriksaanForm;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var PemeriksaanForm $model */
/** @var Reservasi $reservasi */

$pasien = $reservasi->pasien;
$namaPasien = $pasien !== null ? $pasien->getNamaLengkap() : ('Pasien #' . $reservasi->nik);

$this->title = 'Hasil Pemeriksaan · ' . $namaPasien . ' (' . $reservasi->kode_antrian . ')';
$this->params['breadcrumbs'][] = ['label' => 'Konsultasi', 'url' => ['index2', 'tanggal' => $reservasi->jadwal->tanggal]];
$this->params['breadcrumbs'][] = 'Catat Pemeriksaan';
?>
<div class="dokter-periksa">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div>
            <h1 class="h3 fw-bold mb-1"><?= Html::encode($this->title) ?></h1>
            <p class="text-body-secondary small mb-0">
                NIK <?= Html::encode((string) $reservasi->nik) ?>
                · Keluhan: <?= Html::encode($reservasi->keluhan ?: '-') ?>
            </p>
        </div>
        <?= Html::a('Kembali', ['index2', 'tanggal' => $reservasi->jadwal->tanggal], ['class' => 'btn btn-outline-secondary btn-sm']) ?>
    </div>

    <div class="yai-card p-4">
        <?= $this->render('_form', [
            'model' => $model,
            'reservasi' => $reservasi,
        ]) ?>
    </div>
</div>
