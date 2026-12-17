<?php

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'Tambah Akun Pasien - Clinic Y.A.I';
?>

<div class="pasien-create" style="max-width: 500px; margin: 40px auto;">
    <div class="card shadow-sm">
        <div class="card-header bg-info text-white">
            <h4 class="mb-0"><?= Html::encode($this->title) ?></h4>
        </div>
        <div class="card-body">
            <?php $form = ActiveForm::begin(['id' => 'form-pasien']); ?>

                <?= $form->field($model, 'username')->textInput(['autofocus' => true, 'placeholder' => 'Masukkan username pasien']) ?>

                <?= $form->field($model, 'email')->textInput(['placeholder' => 'contoh@email.com']) ?>

                <?= $form->field($model, 'password')->passwordInput(['placeholder' => 'Minimal 6 karakter']) ?>

                <div class="form-group mt-3">
                    <?= Html::submitButton('Simpan Pasien', ['class' => 'btn btn-info text-white w-100']) ?>
                </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>