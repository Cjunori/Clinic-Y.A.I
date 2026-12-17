<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var \common\models\ContactForm $model */

use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

$this->title = 'Kontak Layanan Pendaftaran';
?>
<div class="site-contact pendaftaran-page">
    <div class="pendaftaran-hero">
        <span class="pendaftaran-badge">Petugas Pendaftaran</span>
        <h1><?= Html::encode($this->title) ?></h1>
        <p>Kirim pesan atau pertanyaan terkait administrasi pendaftaran dan layanan Klinik Y.A.I.</p>
    </div>

    <div class="pendaftaran-grid">
        <div class="pendaftaran-card">
            <h3>Formulir Kontak</h3>

            <?php $form = ActiveForm::begin(['id' => 'contact-form']); ?>

                <?= $form->field($model, 'name')->textInput(['autofocus' => true, 'placeholder' => 'Nama lengkap']) ?>

                <?= $form->field($model, 'email')->textInput(['placeholder' => 'Alamat email aktif']) ?>

                <?= $form->field($model, 'subject')->textInput(['placeholder' => 'Subjek pesan']) ?>

                <?= $form->field($model, 'body')->textarea(['rows' => 5, 'placeholder' => 'Tulis pesan Anda...']) ?>

                <div class="form-group mt-3">
                    <?= Html::submitButton('Kirim Pesan', ['class' => 'pendaftaran-btn', 'name' => 'contact-button']) ?>
                </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>