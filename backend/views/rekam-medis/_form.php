<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\RekamMedis $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="rekam-medis-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'id_reservasi')->textInput() ?>

    <?= $form->field($model, 'id_dokter')->textInput() ?>

    <?= $form->field($model, 'catatan_pemeriksaan')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'diagnosis')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'tindakan')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'resep')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'dibuat_pada')->textInput() ?>

    <?= $form->field($model, 'diubah_pada')->textInput() ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
