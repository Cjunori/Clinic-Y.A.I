<?php

declare(strict_types=1);

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;

$this->title = 'Daftar Akun | Y.A.I KLINIK';

$this->registerCssFile('@web/css/auth.css', [
    'depends' => [\frontend\assets\AppAsset::class],
]);

?>

<div class="yai-auth-page yai-signup-page">

    <div class="yai-auth-wrapper yai-signup-wrapper">

        <!-- Bagian kiri -->
        <div class="yai-auth-brand">

            <div class="yai-brand-content">

                <div class="yai-brand-logo">
                    <div class="yai-logo-icon">
                        <i class="fas fa-heartbeat"></i>
                    </div>

                    <div>
                        <h2>Y.A.I <span>KLINIK</span></h2>
                        <small>HEALTHCARE MANAGEMENT</small>
                    </div>
                </div>

                <div class="yai-brand-main">

                    <span class="yai-brand-label">
                        <i class="fas fa-user-plus"></i>
                        JOIN OUR PATIENT PORTAL
                    </span>

                    <h1>Mulai Perjalanan<br>
                        Sehat Anda.
                    </h1>

                    <p>
                        Bergabung bersama Y.A.I KLINIK dan nikmati
                        kemudahan mengakses layanan kesehatan
                        secara online kapan saja.
                    </p>

                </div>

                <div class="yai-brand-features">

                    <div class="yai-feature-item">
                        <i class="fas fa-calendar-check"></i>
                        <span>Reservasi Lebih Mudah</span>
                    </div>

                    <div class="yai-feature-item">
                        <i class="fas fa-file-medical"></i>
                        <span>Riwayat Kesehatan</span>
                    </div>

                    <div class="yai-feature-item">
                        <i class="fas fa-user-doctor"></i>
                        <span>Layanan Dokter Terpercaya</span>
                    </div>

                </div>

                <div class="yai-brand-footer">
                    © <?= date('Y') ?> Y.A.I KLINIK. All Rights Reserved.
                </div>

            </div>

        </div>

        <!-- Bagian kanan -->
        <div class="yai-auth-form-section">

            <div class="yai-auth-form-container yai-signup-container">

                <div class="yai-mobile-logo">
                    <i class="fas fa-heartbeat"></i>
                    Y.A.I KLINIK
                </div>

                <div class="yai-form-heading">

                    <span class="yai-form-tag">
                        CREATE YOUR ACCOUNT
                    </span>

                    <h2>Buat Akun Pasien</h2>

                    <p>
                        Lengkapi informasi berikut untuk membuat
                        akun portal pasien Y.A.I KLINIK.
                    </p>

                </div>

                <?php if (Yii::$app->session->hasFlash('error')): ?>
                    <div class="yai-alert yai-alert-error">
                        <?= Html::encode(
                            Yii::$app->session->getFlash('error')
                        ) ?>
                    </div>
                <?php endif; ?>

                <?php if (Yii::$app->session->hasFlash('success')): ?>
                    <div class="yai-alert yai-alert-success">
                        <?= Html::encode(
                            Yii::$app->session->getFlash('success')
                        ) ?>
                    </div>
                <?php endif; ?>

                <?php $form = ActiveForm::begin([
                    'id' => 'yai-signup-form',
                    'options' => [
                        'class' => 'yai-auth-form',
                    ],
                    'fieldConfig' => [
                        'template' => "{label}\n{input}\n{error}",
                        'labelOptions' => [
                            'class' => 'yai-form-label',
                        ],
                        'inputOptions' => [
                            'class' => 'yai-form-input',
                        ],
                        'errorOptions' => [
                            'class' => 'yai-form-error',
                        ],
                    ],
                ]); ?>

                <div class="yai-signup-grid">

                    <div class="yai-form-group">
                        <?= $form->field($model, 'username', [
                            'options' => ['class' => 'yai-field'],
                        ])->textInput([
                            'placeholder' => 'Contoh: dimas123',
                            'autocomplete' => 'username',
                        ])->label('Username') ?>
                    </div>

                    <div class="yai-form-group">
                        <?= $form->field($model, 'email', [
                            'options' => ['class' => 'yai-field'],
                        ])->textInput([
                            'placeholder' => 'nama@email.com',
                            'type' => 'email',
                            'autocomplete' => 'email',
                        ])->label('Alamat Email') ?>
                    </div>

                    <div class="yai-form-group yai-full-width">
                        <?= $form->field($model, 'password', [
                            'options' => ['class' => 'yai-field'],
                        ])->passwordInput([
                            'placeholder' => 'Minimal sesuai ketentuan password',
                            'autocomplete' => 'new-password',
                        ])->label('Password') ?>
                    </div>

                    <div class="yai-form-group yai-full-width">
                        <?= $form->field($model, 'password_repeat', [
                            'options' => ['class' => 'yai-field'],
                        ])->passwordInput([
                            'placeholder' => 'Masukkan ulang password',
                            'autocomplete' => 'new-password',
                        ])->label('Konfirmasi Password') ?>
                    </div>

                </div>

                <div class="yai-signup-note">
                    <i class="fas fa-circle-info"></i>
                    <p>
                        Pastikan email yang Anda masukkan aktif
                        agar dapat menerima informasi akun.
                    </p>
                </div>

                <button type="submit" class="yai-submit-button">
                    Buat Akun Sekarang
                    <i class="fas fa-arrow-right"></i>
                </button>

                <?php ActiveForm::end(); ?>

                <div class="yai-auth-divider">
                    <span>SUDAH MEMILIKI AKUN?</span>
                </div>

                <div class="yai-register-link">
                    Silakan
                    <a href="<?= Url::to(['/site/login']) ?>">
                        masuk ke akun Anda
                    </a>
                </div>

                <div class="yai-auth-security">
                    <i class="fas fa-shield-halved"></i>
                    <span>Portal pasien Y.A.I KLINIK</span>
                </div>

            </div>

        </div>

    </div>

</div>