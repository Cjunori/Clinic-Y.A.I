<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var \common\models\LoginForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'Masuk Portal Petugas Pendaftaran';
$htmlIcon = <<<HTML
{label}<div class="input-group"><span class="input-group-text" aria-hidden="true">%s</span>{input}</div>{error}{hint}
HTML;
$labelOptions = ['class' => 'form-label fw-semibold small'];
?>
<div class="card border-0 overflow-hidden login-split-card">
    <div class="row g-0">

        <!-- Brand panel -->
        <div class="col-md-5 d-none d-md-flex login-brand-panel text-white">
            <div class="d-flex flex-column justify-content-between p-4 p-lg-5 w-100 position-relative">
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
                        Portal<br>Petugas Pendaftaran
                    </h2>
                    <p class="opacity-75 mb-0 login-brand-text">
                        Kelola jadwal praktik dokter, laporan kunjungan pasien, dan tiket layanan pelanggan Y.A.I KLINIK.
                    </p>
                </div>
            </div>
        </div>

        <!-- Form panel -->
        <div class="col-md-7">
            <div class="p-4 p-lg-5">
                <div class="text-center mb-4">
                    <div class="d-md-none mb-3">
                        <?= Html::img(
                            Yii::getAlias('@web/images/logo-yai-klinik.svg'),
                            [
                                'alt' => 'Y.A.I KLINIK',
                                'height' => 36,
                            ],
                        ) ?>
                    </div>
                    <h1 class="h3 fw-bold mb-1"><?= Html::encode($this->title) ?></h1>
                    <p class="text-body-secondary small">Masukkan akun Petugas Pendaftaran Anda untuk melanjutkan</p>
                </div>

                <?php $form = ActiveForm::begin(['id' => 'login-form']); ?>

                <div class="mb-3">
                    <?= $form->field($model, 'email', [
                        'options' => ['class' => 'mb-0'],
                        'template' => sprintf($htmlIcon, '<i class="fa-regular fa-envelope"></i>'),
                        'inputOptions' => [
                            'class' => 'form-control',
                            'placeholder' => 'admin@yaiklinik.id',
                            'autofocus' => true,
                        ],
                    ])->input('email')->label('Alamat Email Admin', $labelOptions) ?>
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

                <div class="d-grid">
                    <?= Html::submitButton(
                        'Masuk ke Portal Admin',
                        [
                            'class' => 'btn login-btn btn-lg rounded-3 text-white',
                            'name' => 'login-button',
                        ],
                    ) ?>
                </div>

                 <div class="text-center small text-body-secondary">

                <?php ActiveForm::end(); ?>

            </div>
        </div>

    </div>
</div>
