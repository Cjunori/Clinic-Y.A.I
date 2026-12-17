<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var \frontend\models\PasswordResetRequestForm|\common\models\PasswordResetRequestForm $model */

use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

$this->title = 'Request Reset Password';
?>
<div class="site-request-password-reset pendaftaran-page">
    <div class="pendaftaran-hero">
        <span class="pendaftaran-badge">Petugas Pendaftaran</span>
        <h1><?= Html::encode($this->title) ?></h1>
        <p>Masukkan email akun Anda. Tautan untuk mengatur ulang password akan dikirimkan ke email tersebut.</p>
    </div>

    <div class="pendaftaran-grid">
        <div class="pendaftaran-card">
            <h3>Kirim Tautan Reset</h3>

            <?php $form = ActiveForm::begin(['id' => 'request-password-reset-form']); ?>

                <?= $form->field($model, 'email')->textInput(['autofocus' => true, 'placeholder' => 'Masukkan email terdaftar']) ?>

                <div class="form-group mt-3">
                    <?= Html::submitButton('Kirim', ['class' => 'pendaftaran-btn']) ?>
                    <?= Html::a('Kembali ke Login', ['site/login'], ['class' => 'pendaftaran-btn']) ?>
                </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>