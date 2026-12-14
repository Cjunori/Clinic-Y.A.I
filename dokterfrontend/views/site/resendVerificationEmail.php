<?php

declare(strict_types=1);

use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var \dokterfrontend\models\ResendVerificationEmailForm $model */

$this->title = 'Kirim Ulang Email Verifikasi - Clinic Y.A.I';
?>
<div class="site-resend-verification-email">
    <div class="dokter-hero">
        <span class="dokter-badge">Verifikasi Akun</span>
        <h1>Kirim Ulang Email Verifikasi</h1>
        <p>
            Masukkan alamat email yang digunakan saat mendaftar agar kami dapat mengirimkan kembali
            tautan verifikasi akun dokter kamu.
        </p>
        <?= Html::a('Kembali ke Beranda', ['site/index'], ['class' => 'dokter-btn']) ?>
    </div>

    <div class="dokter-grid">
        <div class="dokter-card">
            <h3>Form Kirim Ulang</h3>
            <p>Pastikan alamat email sudah benar dan cek juga folder Spam/Promosi bila perlu.</p>

            <?php $form = ActiveForm::begin(['id' => 'resend-verification-email-form']); ?>

                <?= $form->field($model, 'email')->textInput(['autofocus' => true]) ?>

                <div class="form-group mt-3">
                    <?= Html::submitButton('Kirim Ulang', ['class' => 'dokter-btn border-0', 'name' => 'resend-verification-email-button']) ?>
                </div>

            <?php ActiveForm::end(); ?>
        </div>

        <div class="dokter-card">
            <h3>Akun Sudah Terverifikasi?</h3>
            <p>
                Jika akun dokter kamu sudah aktif atau ingin membuat akun baru, gunakan tautan di bawah ini.
            </p>
            <?= Html::a('Masuk (Login)', ['site/login'], ['class' => 'dokter-btn']) ?>
            <?= Html::a('Daftar Akun', ['site/signup'], ['class' => 'dokter-btn']) ?>
        </div>
    </div>
</div>