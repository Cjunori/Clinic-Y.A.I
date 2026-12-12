<?php

declare(strict_types=1);

use petugasBackend\models\WalkInForm;
use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var WalkInForm $model */
/** @var array<int, string> $jadwalItems */
/** @var string $tanggal */

$this->title = 'Daftar Pasien Walk-In & Check-In Otomatis';
$this->params['breadcrumbs'][] = ['label' => 'Antrean & Check-In', 'url' => ['/site/index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="antrean-walk-in">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div>
            <h1 class="h3 fw-bold mb-1"><?= Html::encode($this->title) ?></h1>
            <p class="text-body-secondary small mb-0">
                Daftarkan pasien walk-in di loket untuk langsung masuk ke antrean Menunggu.
            </p>
        </div>
        <?= Html::a('Kembali ke Beranda', ['/site/index'], ['class' => 'btn btn-outline-secondary btn-sm']) ?>
    </div>

    <div class="card yai-card p-4">
        <?php if ($jadwalItems === []): ?>
            <div class="alert alert-warning mb-0">
                Belum ada jadwal praktik dokter yang aktif dan masih memiliki sisa kuota.
            </div>
        <?php else: ?>
            <?php $form = ActiveForm::begin(); ?>
                <div class="row g-3">
                    <div class="col-md-4">
                        <?= $form->field($model, 'nik')->textInput([
                            'placeholder' => 'Contoh: 123456',
                            'autofocus' => true,
                        ]) ?>
                    </div>
                    <div class="col-md-8">
                        <?= $form->field($model, 'nama')->textInput([
                            'placeholder' => 'Nama lengkap pasien',
                        ]) ?>
                    </div>
                    <div class="col-md-4">
                        <?= $form->field($model, 'no_telp')->textInput([
                            'placeholder' => 'Contoh: 812345678',
                        ]) ?>
                    </div>
                    <div class="col-md-4">
                        <?= $form->field($model, 'email')->input('email', [
                            'placeholder' => 'opsional',
                        ]) ?>
                    </div>
                    <div class="col-md-4">
                        <?= $form->field($model, 'tgl_lahir')->input('date') ?>
                    </div>
                    <div class="col-12">
                        <?= $form->field($model, 'alamat')->textInput([
                            'maxlength' => 32,
                            'placeholder' => 'Alamat singkat (maks. 32 karakter)',
                        ]) ?>
                    </div>
                    <div class="col-12">
                        <?= $form->field($model, 'id_jadwal')->dropDownList($jadwalItems, [
                            'prompt' => '-- Pilih Slot Praktik --',
                            'class' => 'form-select',
                        ]) ?>
                    </div>
                    <div class="col-12">
                        <?= $form->field($model, 'keluhan')->textarea([
                            'rows' => 3,
                            'placeholder' => 'Tuliskan keluhan pasien...',
                        ]) ?>
                    </div>
                </div>

                <div class="mt-3 d-flex gap-2">
                    <?= Html::submitButton('Simpan &amp; Beri Antrean', ['class' => 'btn btn-primary btn-yai-primary']) ?>
                    <?= Html::a('Batal', ['/site/index'], ['class' => 'btn btn-outline-secondary']) ?>
                </div>
            <?php ActiveForm::end(); ?>
        <?php endif; ?>
    </div>
</div>
