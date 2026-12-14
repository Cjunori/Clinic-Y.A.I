<?php

declare(strict_types=1);

use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
//** @var \dokterfrontend\models\PasswordResetRequestForm $model */

$this->title = 'Reset Kata Sandi - Clinic Y.A.I';
?>
<div class="site-request-password-reset">
    <div class="dokter-hero">
        <span class="dokter-badge">Pemulihan Akun</span>
        <h1>Reset Kata Sandi</h1>
        <p>
            Masukkan alamat email dokter yang terdaftar. Kami akan mengirimkan tautan untuk mengatur ulang
            kata sandi akun kamu.
        </p>
        <?= Html::a('Kembali ke Beranda', ['site/index'], ['class' => 'dokter-btn']) ?>
    </div>

    <div class="dokter-grid">
        <div class="dokter-card">
            <h3>Permintaan Tautan Reset</h3>
            <p>Gunakan email yang aktif dan terdaftar pada akun portal dokter.</p>

            <?php $form = ActiveForm::begin(['id' => 'request-password-reset-form']); ?>

                <?= $form->field($model, 'email')->textInput(['autofocus' => true]) ?>

                <div class="form-group mt-3">
                    <?= Html::submitButton('Kirim Tautan Reset', ['class' => 'dokter-btn border-0', 'name' => 'request-password-reset-button']) ?>
                </div>

            <?php ActiveForm::end(); ?>
        </div>

        <div class="dokter-card">
            <h3>Sudah Ingat Kata Sandinya?</h3>
            <p>
                Kalau kamu sudah mengingat kata sandi atau ingin mendaftar akun baru, silakan gunakan tautan berikut.
            </p>
            <?= Html::a('Kembali ke Login', ['site/login'], ['class' => 'dokter-btn']) ?>
            <?= Html::a('Daftar Akun', ['site/signup'], ['class' => 'dokter-btn']) ?>
        </div>
    </div>
</div>