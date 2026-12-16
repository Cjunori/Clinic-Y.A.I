<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\JadwalDokter $jadwal */
/** @var common\models\JadwalDokter[] $jadwalList */
/** @var common\models\Pasien $pasien */
/** @var pasienBackend\models\ReservasiForm $model */

use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Buat Janji Temu - Y.A.I KLINIK';
$this->params['breadcrumbs'][] = ['label' => 'Jadwal dan Dokter', 'url' => ['index2']];
$this->params['breadcrumbs'][] = 'Buat Janji Temu';

$layananOptions = [
    'Medical Check-Up' => 'Medical Check-Up',
    'Vaksinasi' => 'Vaksinasi',
    'Konsultasi Dokter' => 'Konsultasi Dokter',
];
foreach ($jadwalList as $j) {
    $nama = $j->layanan->nama_layanan ?? null;
    if ($nama !== null && $nama !== '') {
        $layananOptions[$nama] = $nama;
    }
}
?>
<div class="jadwal-dokter-reservasi">
    <div class="card yai-card p-4">
        <h1 class="h3 fw-bold mb-1"><?= Html::encode($this->title) ?></h1>
        <p class="text-body-secondary mb-4">
            Pilih dokter, tanggal, slot jam praktik, dan tulis keluhan Anda.
        </p>

        <?php $form = ActiveForm::begin(); ?>

            <?= $form->field($model, 'layanan')->dropDownList(
                $layananOptions,
                ['class' => 'form-select mb-3'],
            ) ?>

            <?= $form->field($model, 'tanggal')->input('date', [
                'min' => date('Y-m-d'),
                'class' => 'form-control mb-3',
            ]) ?>

            <?= $form->field($model, 'id_jadwal')->dropDownList(
                ArrayHelper::map($jadwalList, 'id_jadwal', static function ($j) {
                    $dokter = $j->dokter->user->username ?? 'Dokter';
                    $jam = substr((string) $j->jam_mulai, 0, 5) . ' - ' . substr((string) $j->jam_selesai, 0, 5) . ' WIB';
                    $sisa = $j->getSisaKuota();
                    return $dokter . ' · ' . $j->tanggal . ' · ' . $jam . ' (Sisa kuota: ' . $sisa . ')';
                }),
                [
                    'prompt' => '-- Pilih Jadwal Praktik --',
                    'class' => 'form-select mb-3',
                ],
            ) ?>

            <?= $form->field($model, 'keluhan')->textarea([
                'rows' => 3,
                'class' => 'form-control mb-3',
                'placeholder' => 'Tuliskan keluhan utama atau keperluan kunjungan Anda...',
            ]) ?>

            <div class="d-flex flex-wrap gap-2 mt-3">
                <?= Html::submitButton('Konfirmasi & Simpan Reservasi', ['class' => 'btn btn-primary']) ?>
                <?= Html::a('Batal', ['index2', 'tanggal' => $jadwal->tanggal], ['class' => 'btn btn-outline-secondary']) ?>
            </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>
