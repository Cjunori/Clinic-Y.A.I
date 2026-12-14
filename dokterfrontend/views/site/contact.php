<?php

declare(strict_types=1);

use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var \dokterfrontend\models\ContactForm $model */

$this->title = 'Kontak Klinik - Clinic Y.A.I';
?>
<div class="site-contact">
    <div class="dokter-hero">
        <span class="dokter-badge">Bantuan & Operasional</span>
        <h1>Kontak Klinik</h1>
        <p>
            Hubungi tim administrasi atau dukungan teknis Clinic Y.A.I apabila ada kendala jadwal praktik,
            perubahan shift, atau pertanyaan operasional.
        </p>
        <?= Html::a('Kembali ke Beranda', ['site/index'], ['class' => 'dokter-btn']) ?>
    </div>

    <div class="dokter-grid">
        <div class="dokter-card">
            <h3>Kirim Pesan</h3>
            <p>Isi formulir di bawah ini untuk mengirim pesan ke pengelola klinik.</p>

            <?php $form = ActiveForm::begin(['id' => 'contact-form']); ?>

                <?= $form->field($model, 'name')->textInput(['autofocus' => true]) ?>

                <?= $form->field($model, 'email') ?>

                <?= $form->field($model, 'subject') ?>

                <?= $form->field($model, 'body')->textarea(['rows' => 5]) ?>

                <div class="form-group mt-3">
                    <?= Html::submitButton('Kirim Pesan', ['class' => 'dokter-btn border-0', 'name' => 'contact-button']) ?>
                </div>

            <?php ActiveForm::end(); ?>
        </div>

        <div class="dokter-card">
            <h3>Informasi Layanan</h3>
            <p>
                Jika formulir email belum aktif di server lokal, kamu tetap bisa mencatat keperluan administratif
                atau berkoordinasi langsung dengan bagian terkait di klinik.
            </p>
            <p class="mt-3">
                <strong>Jam Operasional:</strong> Senin – Sabtu, sesuai jadwal pelayanan klinik.
            </p>
        </div>
    </div>
</div>