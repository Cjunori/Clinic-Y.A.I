<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var \frontend\models\ResetPasswordForm|\common\models\ResetPasswordForm $model */

use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

$this->title = 'Reset Password';
?>
<div class="site-reset-password pendaftaran-page">
    <div class="pendaftaran-hero">
        <span class="pendaftaran-badge">Petugas Pendaftaran</span>
        <h1><?= Html::encode($this->title) ?></h1>
        <p>Silakan masukkan password baru untuk akun petugas pendaftaran Anda.</p>
    </div>

    <div class="pendaftaran-grid">
        <div class="pendaftaran-card">
            <h3>Password Baru</h3>

            <?php $form = ActiveForm::begin(['id' => 'reset-password-form']); ?>

                <?= $form->field($model, 'password')->passwordInput(['autofocus' => true, 'placeholder' => 'Masukkan password baru']) ?>

                <div class="form-group mt-3">
                    <?= Html::submitButton('Simpan Password', ['class' => 'pendaftaran-btn']) ?>
                    <?= Html::a('Kembali ke Login', ['site/login'], ['class' => 'pendaftaran-btn']) ?>
                </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>