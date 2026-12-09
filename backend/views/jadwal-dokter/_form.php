<?php

declare(strict_types=1);

use common\models\Dokter;
use common\models\JadwalDokter;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\JadwalDokter $model */
/** @var yii\widgets\ActiveForm $form */

$dokterItems = ArrayHelper::map(
    Dokter::find()->joinWith('pengguna')->orderBy(['pengguna.nama' => SORT_ASC])->all(),
    'id',
    'labelLengkap'
);
?>

<div class="jadwal-dokter-form yai-card p-4">

    <?php $form = ActiveForm::begin(); ?>

    <div class="row g-3">
        <div class="col-md-6">
            <?= $form->field($model, 'dokter_id')->dropDownList(
                $dokterItems,
                ['prompt' => '-- Pilih Dokter --', 'class' => 'form-select']
            ) ?>
        </div>

        <div class="col-md-6">
            <?= $form->field($model, 'hari')->dropDownList(
                JadwalDokter::hariList(),
                ['prompt' => '-- Pilih Hari Praktik --', 'class' => 'form-select']
            ) ?>
        </div>

        <div class="col-md-4">
            <?= $form->field($model, 'jam_slot')->textInput([
                'maxlength' => true,
                'placeholder' => 'Contoh: 08:00 - 09:00',
            ]) ?>
        </div>

        <div class="col-md-4">
            <?= $form->field($model, 'kuota')->input('number', [
                'min' => 1,
                'max' => 30,
            ]) ?>
        </div>

        <div class="col-md-4">
            <?= $form->field($model, 'aktif')->dropDownList(
                [1 => 'Aktif', 0 => 'Nonaktif'],
                ['class' => 'form-select']
            ) ?>
        </div>
    </div>

    <div class="form-group mt-4 d-flex gap-2">
        <?= Html::submitButton('Simpan Jadwal', ['class' => 'btn btn-success']) ?>
        <?= Html::a('Batal', ['index2'], ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
