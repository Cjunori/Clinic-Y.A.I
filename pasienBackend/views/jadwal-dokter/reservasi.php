<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\JadwalDokter $jadwal */
/** @var common\models\Pasien $PasienBackend */
/** @var PasienBackend\models\ReservasiForm $model */

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\widgets\DetailView;

$this->title = 'Konfirmasi Reservasi';
$this->params['breadcrumbs'][] = ['label' => 'Jadwal dan Dokter', 'url' => ['index2']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="jadwal-dokter-reservasi">
    <h1><?= Html::encode($this->title) ?></h1>
    <p class="text-body-secondary">
        Periksa detail jadwal pilihan Anda dan tuliskan keluhan utama untuk mendapatkan nomor antrean otomatis.
    </p>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header fw-bold">Ringkasan Jadwal &amp; Pasien</div>
                <div class="card-body">
                    <?= DetailView::widget([
                        'model' => $jadwal,
                        'attributes' => [
                            [
                                'label' => 'Nama Pasien',
                                'value' => ($PasienBackend->user->username ?? '-') . ' (NIK: ' . $PasienBackend->nik . ')',
                            ],
                            [
                                'label' => 'Dokter',
                                'value' => $jadwal->dokter->user->username ?? '-',
                            ],
                            [
                                'label' => 'Poli / Layanan',
                                'value' => ($jadwal->layanan->poli->nama_poli ?? '-') . ' — ' . ($jadwal->layanan->nama_layanan ?? '-'),
                            ],
                            [
                                'label' => 'Tanggal Kunjungan',
                                'value' => Yii::$app->formatter->asDate($jadwal->tanggal, 'php:d M Y'),
                            ],
                            [
                                'label' => 'Jam Praktik',
                                'value' => substr($jadwal->jam_mulai, 0, 5) . ' - ' . substr($jadwal->jam_selesai, 0, 5) . ' WIB',
                            ],
                            [
                                'label' => 'Sisa Kuota',
                                'value' => $jadwal->getSisaKuota() . ' dari ' . $jadwal->kuota . ' slot',
                            ],
                        ],
                    ]) ?>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card">
                <div class="card-header fw-bold">Formulir Keluhan &amp; Konfirmasi</div>
                <div class="card-body">
                    <?php $form = ActiveForm::begin(); ?>

                    <?= $form->field($model, 'id_jadwal')->hiddenInput()->label(false) ?>

                    <?= $form->field($model, 'keluhan')->textarea([
                        'rows' => 4,
                        'placeholder' => 'Contoh: Medical Check-Up tahunan, vaksin influenza dewasa, atau demam sejak 2 hari...',
                    ]) ?>

                    <div class="form-group d-flex gap-2 mt-3">
                        <?= Html::submitButton('Konfirmasi &amp; Ambil Antrean', ['class' => 'btn btn-success']) ?>
                        <?= Html::a('Batal', ['index2', 'tanggal' => $jadwal->tanggal], ['class' => 'btn btn-outline-secondary']) ?>
                    </div>

                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </div>
</div>
