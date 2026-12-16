<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var \common\models\LoginForm $model */

use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

$this->title = 'Login Petugas Pendaftaran';
?>
<div class="site-login pendaftaran-login">
    <div class="pendaftaran-hero">
        <span class="pendaftaran-badge">Petugas Pendaftaran</span>
        <h1><?= Html::encode($this->title) ?></h1>
        <p>Silakan masuk menggunakan akun petugas pendaftaran untuk mengakses layanan registrasi klinik.</p>
    </div>

    <div class="pendaftaran-grid">
        <div class="pendaftaran-card">
            <h3>Masuk ke Sistem</h3>

            <?php $form = ActiveForm::begin(['id' => 'login-form']); ?>

                <?= $form->field($model, 'username')->textInput(['autofocus' => true, 'placeholder' => 'Masukkan username']) ?>

                <?= $form->field($model, 'password')->passwordInput(['placeholder' => 'Masukkan password']) ?>

                <?= $form->field($model, 'rememberMe')->checkbox() ?>

                <div class="form-group mt-3">
                    <?= Html::submitButton('Login Petugas Pendaftaran', ['class' => 'pendaftaran-btn', 'name' => 'login-button']) ?>
                </div>

                <div class="mt-3">
                    <p class="mb-1">
                        Lupa password? <?= Html::a('Reset password', ['site/request-password-reset']) ?>.
                    </p>
                    <p class="mb-0">
                        Belum menerima email verifikasi? <?= Html::a('Kirim ulang verifikasi', ['site/resend-verification-email']) ?>.
                    </p>
                </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>