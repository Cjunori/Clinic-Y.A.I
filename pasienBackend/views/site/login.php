<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var \PasienBackend\models\PatientLoginForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'Masuk Portal Pasien';
$htmlIcon = <<<HTML
{label}<div class="input-group"><span class="input-group-text" aria-hidden="true">%s</span>{input}</div>{error}{hint}
HTML;
$labelOptions = ['class' => 'form-label fw-semibold small'];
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
                        Portal<br>Pasien Klinik
                    </h2>
                    <p class="opacity-75 mb-0 login-brand-text">
                        Masuk untuk memesan jadwal dokter, memantau nomor antrean, dan melihat riwayat hasil pemeriksaan Anda.
                    </p>
                </div>
            </div>
        </div>

        <!-- Form panel -->
        <div class="col-md-7">
            <div class="p-4 p-lg-5">
                <div class="text-center mb-4">
                    <h1 class="h3 fw-bold mb-1"><?= Html::encode($this->title) ?></h1>
                    <p class="text-body-secondary small">Masukkan akun PasienBackend Anda untuk melanjutkan</p>
                </div>

                <?php $form = ActiveForm::begin(['id' => 'login-form']); ?>

                <div class="mb-3">
                    <?= $form->field($model, 'email', [
                        'options' => ['class' => 'mb-0'],
                        'template' => sprintf($htmlIcon, '<i class="fa-regular fa-envelope"></i>'),
                        'inputOptions' => [
                            'class' => 'form-control',
                            'placeholder' => 'PasienBackend@yaiklinik.id',
                            'autofocus' => true,
                        ],
                    ])->input('email')->label('Alamat Email', $labelOptions) ?>
                </div>

                <div class="mb-3">
                    <?= $form->field($model, 'password', [
                        'options' => ['class' => 'mb-0'],
                        'template' => sprintf($htmlIcon, '<i class="fa-solid fa-lock"></i>'),
                        'inputOptions' => [
                            'class' => 'form-control',
                            'placeholder' => 'Kata sandi',
                        ],
                    ])->passwordInput()->label('Kata Sandi', $labelOptions) ?>
                </div>

                <div class="mb-4">
                    <?= $form->field($model, 'rememberMe')->checkbox() ?>
                </div>

                <div class="d-grid mb-3">
                    <?= Html::submitButton(
                        'Masuk Sekarang',
                        [
                            'class' => 'btn login-btn btn-lg rounded-3 text-white',
                            'name' => 'login-button',
                        ],
                    ) ?>
                </div>

                <?php ActiveForm::end(); ?>

                <div class="text-center small text-body-secondary">
                    Belum punya akun PasienBackend? <?= Html::a('Daftar Pasien Baru', ['/site/signup']) ?>
                    <span class="mx-1">·</span>
                    <?= Html::a('Kembali ke Beranda', ['/site/index']) ?>
                </div>
            </div>
        </div>
    </div>
</div>
