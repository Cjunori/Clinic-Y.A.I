<?php

declare(strict_types=1);

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;

$this->title = 'Masuk | Y.A.I KLINIK';
$this->registerCssFile('@web/css/auth.css', [
    'depends' => [\frontend\assets\AppAsset::class],
]);

?>

<div class="yai-auth-page">
    <div class="yai-auth-wrapper">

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
                        <i class="fas fa-shield-heart"></i>
                        HEALTHCARE PLATFORM
                    </span>

                    <h1>Selamat Datang<br>
                        Kembali!
                    </h1>

                    <p>
                        Akses layanan kesehatan dengan lebih mudah.
                        Kelola reservasi, jadwal dokter, dan riwayat
                        kunjungan Anda dalam satu platform.
                    </p>
                </div>

                <div class="yai-brand-features">
                    <div class="yai-feature-item">
                        <i class="fas fa-calendar-check"></i>
                        <span>Reservasi Online</span>
                    </div>

                    <div class="yai-feature-item">
                        <i class="fas fa-user-doctor"></i>
                        <span>Dokter Profesional</span>
                    </div>

                    <div class="yai-feature-item">
                        <i class="fas fa-lock"></i>
                        <span>Data Lebih Terjaga</span>
                    </div>
                </div>

                <div class="yai-brand-footer">
                    © <?= date('Y') ?> Y.A.I KLINIK. All Rights Reserved.
                </div>

            </div>
        </div>

        <!-- Bagian kanan -->
        <div class="yai-auth-form-section">

            <div class="yai-auth-form-container">

                <div class="yai-mobile-logo">
                    <i class="fas fa-heartbeat"></i>
                    Y.A.I KLINIK
                </div>

                <div class="yai-form-heading">
                    <span class="yai-form-tag">PATIENT PORTAL</span>

                    <h2>Masuk ke Akun Anda</h2>

                    <p>
                        Silakan masukkan informasi akun untuk
                        melanjutkan ke portal pasien.
                    </p>
                </div>

                <?php if (Yii::$app->session->hasFlash('success')): ?>
                    <div class="yai-alert yai-alert-success">
                        <?= Html::encode(
                            Yii::$app->session->getFlash('success')
                        ) ?>
                    </div>
                <?php endif; ?>

                <?php if (Yii::$app->session->hasFlash('error')): ?>
                    <div class="yai-alert yai-alert-error">
                        <?= Html::encode(
                            Yii::$app->session->getFlash('error')
                        ) ?>
                    </div>
                <?php endif; ?>

                <?php $form = ActiveForm::begin([
                    'id' => 'yai-login-form',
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

                <div class="yai-form-group">
                    <?= $form->field($model, 'username', [
                        'options' => ['class' => 'yai-field'],
                    ])->textInput([
                        'placeholder' => 'Masukkan username atau email',
                        'autocomplete' => 'username',
                    ])->label('Username / Email') ?>
                </div>

                <div class="yai-form-group">
                    <?= $form->field($model, 'password', [
                        'options' => ['class' => 'yai-field'],
                    ])->passwordInput([
                        'placeholder' => 'Masukkan password',
                        'autocomplete' => 'current-password',
                    ])->label('Password') ?>
                </div>

                <div class="yai-form-options">
                    <?php if ($model->canSetRememberMe): ?>
                        <label class="yai-remember">
                            <?= Html::activeCheckbox(
                                $model,
                                'rememberMe',
                                [
                                    'label' => false,
                                    'class' => 'yai-checkbox',
                                ]
                            ) ?>
                            <span>Ingat saya</span>
                        </label>
                    <?php endif; ?>

                    <a href="<?= Url::to(['/site/request-password-reset']) ?>"
                       class="yai-forgot-link">
                        Lupa password?
                    </a>
                </div>

                <button type="submit" class="yai-submit-button">
                    Masuk Sekarang
                    <i class="fas fa-arrow-right"></i>
                </button>

                <?php ActiveForm::end(); ?>

                <div class="yai-auth-divider">
                    <span>ATAU</span>
                </div>

                <div class="yai-register-link">
                    Belum memiliki akun?
                    <a href="<?= Url::to(['/site/signup']) ?>">
                        Daftar sekarang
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