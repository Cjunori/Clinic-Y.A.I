<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var backend\models\TiketCustomerService $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="tiket-customer-service-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'kode_tiket')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'nik')->textInput() ?>

    <?= $form->field($model, 'kategori')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'subjek')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'status')->dropDownList([ 'baru' => 'Baru', 'diproses' => 'Diproses', 'selesai' => 'Selesai', ], ['prompt' => '']) ?>

    <?= $form->field($model, 'ditangani_oleh')->textInput() ?>

    <?= $form->field($model, 'dibuat_pada')->textInput() ?>

    <?= $form->field($model, 'diubah_pada')->textInput() ?>

    <?= $form->field($model, 'waktu_selesai')->textInput() ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
