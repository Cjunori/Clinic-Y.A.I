<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var \frontend\models\ResendVerificationEmailForm|\common\models\ResendVerificationEmailForm $model */

use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

$this->title = 'Kirim Ulang Email Verifikasi';
?>
<div class="site-resend-verification-email pendaftaran-page">
    <div class="pendaftaran-hero">
        <span class="pendaftaran-badge">Petugas Pendaftaran</span>
        <h1><?= Html::encode($this->title) ?></h1>
        <p>Silakan isi email Anda. Email verifikasi baru akan dikirimkan ke alamat tersebut.</p>
    </div>

    <div class="pendaftaran-grid">
        <div class="pendaftaran-card">
            <h3>Verifikasi Akun</h3>

            <?php $form = ActiveForm::begin(['id' => 'resend-verification-email-form']); ?>

                <?= $form->field($model, 'email')->textInput(['autofocus' => true, 'placeholder' => 'Masukkan email Anda']) ?>

                <div class="form-group mt-3">
                    <?= Html::submitButton('Kirim Ulang', ['class' => 'pendaftaran-btn']) ?>
                    <?= Html::a('Kembali ke Login', ['site/login'], ['class' => 'pendaftaran-btn']) ?>
                </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>