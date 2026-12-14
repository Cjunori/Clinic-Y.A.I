<?php

declare(strict_types=1);

use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var \dokterfrontend\models\SignupForm $model */

$this->title = 'Daftar Akun Dokter - Clinic Y.A.I';
?>
<div class="site-signup">
    <div class="dokter-hero">
        <span class="dokter-badge">Registrasi Akun</span>
        <h1>Daftar Akun Dokter</h1>
        <p>
            Buat akun portal dokter Clinic Y.A.I untuk mengakses jadwal praktik, informasi klinik,
            dan layanan yang tersedia.
        </p>
        <?= Html::a('Kembali ke Beranda', ['site/index'], ['class' => 'dokter-btn']) ?>
    </div>

    <div class="dokter-grid">
        <div class="dokter-card">
            <h3>Form Pendaftaran</h3>
            <p>Lengkapi data di bawah ini untuk membuat akun baru.</p>

            <?php $form = ActiveForm::begin(['id' => 'form-signup']); ?>

                <?= $form->field($model, 'username')->textInput(['autofocus' => true]) ?>

                <?= $form->field($model, 'email') ?>

                <?= $form->field($model, 'password')->passwordInput() ?>

                <div class="form-group mt-3">
                    <?= Html::submitButton('Daftar', ['class' => 'dokter-btn border-0', 'name' => 'signup-button']) ?>
                </div>

            <?php ActiveForm::end(); ?>
        </div>

        <div class="dokter-card">
            <h3>Sudah Punya Akun?</h3>
            <p>
                Jika akun dokter kamu sudah terdaftar, silakan masuk menggunakan akun yang sudah ada.
            </p>
            <?= Html::a('Masuk (Login)', ['site/login'], ['class' => 'dokter-btn']) ?>
        </div>
    </div>
</div>