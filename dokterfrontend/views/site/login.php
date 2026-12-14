<?php

declare(strict_types=1);

use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var \common\models\LoginForm $model */

$this->title = 'Masuk Akun Dokter - Clinic Y.A.I';
?>
<div class="site-login">
    <div class="dokter-hero">
        <span class="dokter-badge">Autentikasi Dokter</span>
        <h1>Masuk ke Portal Dokter</h1>
        <p>
            Silakan masuk menggunakan akun dokter terdaftar untuk mengakses jadwal praktik, informasi klinik,
            dan fitur portal dokter Clinic Y.A.I.
        </p>
        <?= Html::a('Kembali ke Beranda', ['site/index'], ['class' => 'dokter-btn']) ?>
    </div>

    <div class="dokter-grid">
        <div class="dokter-card">
            <h3>Form Login</h3>
            <p>Masukkan email dan kata sandi akun kamu.</p>

            <?php $form = ActiveForm::begin(['id' => 'login-form']); ?>

                <?= $form->field($model, 'email')->textInput(['autofocus' => true]) ?>

                <?= $form->field($model, 'password')->passwordInput() ?>

                <?= $form->field($model, 'rememberMe')->checkbox() ?>

                <div class="my-2 text-muted small">
                    Lupa kata sandi? <?= Html::a('Reset kata sandi', ['site/request-password-reset']) ?>.
                    <br>
                    Butuh email verifikasi baru? <?= Html::a('Kirim ulang verifikasi', ['site/resend-verification-email']) ?>.
                </div>

                <div class="form-group mt-3">
                    <?= Html::submitButton('Masuk', ['class' => 'dokter-btn border-0', 'name' => 'login-button']) ?>
                </div>

            <?php ActiveForm::end(); ?>
        </div>

        <div class="dokter-card">
            <h3>Belum Punya Akun?</h3>
            <p>
                Jika belum memiliki akun dokter, daftarkan akun baru terlebih dahulu melalui halaman pendaftaran.
            </p>
            <?= Html::a('Daftar Akun', ['site/signup'], ['class' => 'dokter-btn']) ?>
        </div>
    </div>
</div>