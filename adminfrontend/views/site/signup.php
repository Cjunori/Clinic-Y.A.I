<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var \common\models\SignupForm $model */

use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

$this->title = 'Daftar Akun Pasien - Petugas Pendaftaran';
?>
<div class="site-signup pendaftaran-page">
    <div class="pendaftaran-hero">
        <span class="pendaftaran-badge">Petugas Pendaftaran</span>
        <h1><?= Html::encode($this->title) ?></h1>
        <p>Daftarkan akun pengguna dan data profil pasien baru ke sistem Klinik Y.A.I.</p>
    </div>

    <div class="pendaftaran-grid">
        <div class="pendaftaran-card">
            <h3>Registrasi Pasien</h3>

            <?php $form = ActiveForm::begin(['id' => 'form-signup']); ?>

                <?= $form->field($model, 'username')->textInput(['autofocus' => true, 'placeholder' => 'Nama lengkap']) ?>

                <?= $form->field($model, 'email')->textInput(['placeholder' => 'Alamat email aktif']) ?>

                <?= $form->field($model, 'nik')->textInput(['placeholder' => 'NIK / ID Pasien (angka)']) ?>

                <?= $form->field($model, 'no_telp')->textInput(['placeholder' => 'Nomor telepon (opsional)']) ?>

                <?= $form->field($model, 'tgl_lahir')->input('date') ?>

                <?= $form->field($model, 'alamat')->textInput(['placeholder' => 'Alamat singkat (maks. 32 karakter)']) ?>

                <?= $form->field($model, 'password')->passwordInput(['placeholder' => 'Minimal 6 karakter']) ?>

                <?= $form->field($model, 'password_repeat')->passwordInput(['placeholder' => 'Ulangi kata sandi']) ?>

                <div class="form-group mt-3">
                    <?= Html::submitButton('Daftar Pasien', ['class' => 'pendaftaran-btn', 'name' => 'signup-button']) ?>
                    <?= Html::a('Kembali ke Login', ['site/login'], ['class' => 'pendaftaran-btn']) ?>
                </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>