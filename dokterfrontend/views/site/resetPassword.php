<?php

declare(strict_types=1);

use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var \dokterfrontend\models\ResetPasswordForm $model */

$this->title = 'Atur Ulang Kata Sandi - Clinic Y.A.I';
?>
<div class="site-reset-password">
    <div class="dokter-hero">
        <span class="dokter-badge">Keamanan Akun</span>
        <h1>Atur Ulang Kata Sandi</h1>
        <p>
            Silakan masukkan kata sandi baru untuk akun portal dokter Clinic Y.A.I kamu.
        </p>
        <?= Html::a('Kembali ke Beranda', ['site/index'], ['class' => 'dokter-btn']) ?>
    </div>

    <div class="dokter-grid">
        <div class="dokter-card">
            <h3>Kata Sandi Baru</h3>
            <p>Buat kata sandi yang kuat dan mudah kamu ingat.</p>

            <?php $form = ActiveForm::begin(['id' => 'reset-password-form']); ?>

                <?= $form->field($model, 'password')->passwordInput(['autofocus' => true]) ?>

                <div class="form-group mt-3">
                    <?= Html::submitButton('Simpan Kata Sandi', ['class' => 'dokter-btn border-0', 'name' => 'reset-password-button']) ?>
                </div>

            <?php ActiveForm::end(); ?>
        </div>

        <div class="dokter-card">
            <h3>Butuh Tautan Baru?</h3>
            <p>
                Jika tautan reset kata sandi sudah kedaluwarsa atau tidak valid, minta tautan reset baru
                melalui halaman permintaan reset.
            </p>
            <?= Html::a('Minta Tautan Reset', ['site/request-password-reset'], ['class' => 'dokter-btn']) ?>
            <?= Html::a('Kembali ke Login', ['site/login'], ['class' => 'dokter-btn']) ?>
        </div>
    </div>
</div>