<?php

declare(strict_types=1);

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\adminKlinikModels\Dokter $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="dokter-form yai-card p-4">

    <?php $form = ActiveForm::begin(); ?>

    <div class="row g-3">
        <div class="col-md-3">
            <?= $form->field($model, 'id_dokter')->input('number', [
                'min' => 1,
                'readonly' => !$model->isNewRecord,
                'placeholder' => 'Contoh: 101',
            ]) ?>
        </div>

        <div class="col-md-5">
            <?= $form->field($model, 'nama')->textInput([
                'maxlength' => 255,
                'placeholder' => 'Contoh: dr. Nadia Kusuma, Sp.PD',
            ]) ?>
        </div>

        <div class="col-md-2">
            <?= $form->field($model, 'no_str')->textInput([
                'maxlength' => 20,
                'placeholder' => 'STR-...',
            ]) ?>
        </div>

        <div class="col-md-2">
            <?= $form->field($model, 'spesialisasi')->textInput([
                'maxlength' => 16,
                'placeholder' => 'Contoh: Sp.PD',
            ]) ?>
        </div>
    </div>

    <div class="form-group mt-4 d-flex gap-2">
        <?= Html::submitButton('Simpan Dokter', ['class' => 'btn btn-success']) ?>
        <?= Html::a('Batal', ['index2'], ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
