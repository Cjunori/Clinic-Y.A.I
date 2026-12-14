<?php

declare(strict_types=1);

use common\models\JadwalDokter;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var JadwalDokter $model */
/** @var array<int, string> $layananItems */
?>
<div class="jadwal-dokter-form yai-card p-4">
    <?php $form = ActiveForm::begin(); ?>
        <div class="row g-3">
            <div class="col-md-6">
                <?= $form->field($model, 'id_layanan')->dropDownList($layananItems, [
                    'prompt' => '-- Pilih Poli / Layanan --',
                    'class' => 'form-select',
                ]) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($model, 'tanggal')->input('date', ['min' => date('Y-m-d')]) ?>
            </div>
            <div class="col-md-3">
                <?= $form->field($model, 'jam_mulai')->input('time') ?>
            </div>
            <div class="col-md-3">
                <?= $form->field($model, 'jam_selesai')->input('time') ?>
            </div>
            <div class="col-md-3">
                <?= $form->field($model, 'kuota')->input('number', ['min' => 1, 'max' => 999]) ?>
            </div>
            <div class="col-md-3">
                <?= $form->field($model, 'aktif')->dropDownList([1 => 'Aktif', 0 => 'Nonaktif'], ['class' => 'form-select']) ?>
            </div>
        </div>
        <div class="form-group mt-4 d-flex gap-2">
            <?= Html::submitButton('Simpan Jadwal', ['class' => 'btn btn-success']) ?>
            <?= Html::a('Batal', ['index2', 'tanggal' => $model->tanggal], ['class' => 'btn btn-outline-secondary']) ?>
        </div>
    <?php ActiveForm::end(); ?>
</div>
