<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var adminKlinik\models\Reservasi $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="reservasi-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'kode_antrian')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'nomor_antrian')->textInput() ?>

    <?= $form->field($model, 'nik')->textInput() ?>

    <?= $form->field($model, 'id_jadwal')->textInput() ?>

    <?= $form->field($model, 'keluhan')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'jenis_pendaftaran')->dropDownList([ 'online' => 'Online', 'walk_in' => 'Walk in', ], ['prompt' => '']) ?>

    <?= $form->field($model, 'status')->dropDownList([ 'terjadwal' => 'Terjadwal', 'menunggu' => 'Menunggu', 'pemeriksaan' => 'Pemeriksaan', 'selesai' => 'Selesai', 'batal' => 'Batal', 'tidak_hadir' => 'Tidak hadir', ], ['prompt' => '']) ?>

    <?= $form->field($model, 'waktu_check_in')->textInput() ?>

    <?= $form->field($model, 'waktu_dipanggil')->textInput() ?>

    <?= $form->field($model, 'waktu_selesai')->textInput() ?>

    <?= $form->field($model, 'dibuat_oleh')->textInput() ?>

    <?= $form->field($model, 'dibuat_pada')->textInput() ?>

    <?= $form->field($model, 'diubah_pada')->textInput() ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
