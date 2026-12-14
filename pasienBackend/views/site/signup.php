<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var \PasienBackend\models\SignupForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'Daftar Akun Pasien Baru';
?>
<div class="card border-0 overflow-hidden login-split-card">
    <div class="row g-0">
        <!-- Brand panel -->
        <div class="col-md-5 d-none d-md-flex login-brand-panel text-white">
            <div class="d-flex flex-column justify-content-between p-4 p-lg-5 w-100">
                <div class="d-flex align-items-center gap-2">
                    <?= Html::img(
                        Yii::getAlias('@web/images/logo-yai-klinik.svg'),
                        [
                            'alt' => 'Y.A.I KLINIK',
                            'class' => 'rounded-2',
                            'height' => 40,
                        ],
                    ) ?>
                    <span class="fw-bold fs-5">Y.A.I KLINIK</span>
                </div>
                <div>
                    <h2 class="fw-bold mb-3 login-brand-title">
                        Registrasi<br>Pasien Baru
                    </h2>
                    <p class="opacity-75 mb-0 login-brand-text">
                        Lengkapi data PasienBackend untuk membuat reservasi dokter secara online dan mengakses Portal Pasien.
                    </p>
                </div>
            </div>
        </div>

        <!-- Form panel -->
        <div class="col-md-7">
            <div class="p-4 p-lg-5">
                <div class="text-center mb-4">
                    <h1 class="h3 fw-bold mb-1"><?= Html::encode($this->title) ?></h1>
                    <p class="text-body-secondary small">Buat akun PasienBackend Y.A.I KLINIK</p>
                </div>

                <?php $form = ActiveForm::begin(['id' => 'signup-form']); ?>

                <div class="row g-2">
                    <div class="col-md-6">
                        <?= $form->field($model, 'username')->textInput(['placeholder' => 'Nama lengkap']) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'nik')->input('number', ['min' => 1, 'max' => 2147483647, 'placeholder' => 'Contoh: 100001']) ?>
                    </div>
                </div>

                <div class="row g-2">
                    <div class="col-md-6">
                        <?= $form->field($model, 'email')->input('email', ['placeholder' => 'username@email.id']) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'no_telp')->textInput(['placeholder' => '081234567']) ?>
                    </div>
                </div>

                <div class="row g-2">
                    <div class="col-md-6">
                        <?= $form->field($model, 'tgl_lahir')->input('date') ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'alamat')->textInput(['maxlength' => 32, 'placeholder' => 'Alamat singkat']) ?>
                    </div>
                </div>

                <div class="row g-2">
                    <div class="col-md-6">
                        <?= $form->field($model, 'password')->passwordInput(['placeholder' => 'Minimal 6 karakter']) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'password_repeat')->passwordInput(['placeholder' => 'Ulangi kata sandi']) ?>
                    </div>
                </div>

                <div class="d-grid mt-3 mb-3">
                    <?= Html::submitButton(
                        'Daftar Akun Pasien',
                        [
                            'class' => 'btn login-btn btn-lg rounded-3 text-white',
                            'name' => 'signup-button',
                        ],
                    ) ?>
                </div>

                <?php ActiveForm::end(); ?>

                <div class="text-center small text-body-secondary">
                    Sudah memiliki akun? <?= Html::a('Masuk di sini', ['/site/login']) ?>
                    <span class="mx-1">·</span>
                    <?= Html::a('Kembali ke Beranda', ['/site/index']) ?>
                </div>
            </div>
        </div>
    </div>
</div>
