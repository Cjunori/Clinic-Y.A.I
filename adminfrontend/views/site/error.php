<?php

/** @var yii\web\View $this */
/** @var string $name */
/** @var string $message */
/** @var Throwable $exception */

use yii\helpers\Html;

$this->title = $name;
?>
<div class="site-error pendaftaran-page">
    <div class="pendaftaran-hero">
        <span class="pendaftaran-badge">Petugas Pendaftaran</span>
        <h1><?= Html::encode($this->title) ?></h1>
        <p><?= nl2br(Html::encode($message)) ?></p>
        <?= Html::a('Kembali ke Beranda', ['site/index'], ['class' => 'pendaftaran-btn']) ?>
        <?= Html::a('Halaman Login', ['site/login'], ['class' => 'pendaftaran-btn']) ?>
    </div>

    <div class="pendaftaran-grid">
        <div class="pendaftaran-card">
            <h3>Informasi Kesalahan</h3>
            <p>Terjadi kendala saat memproses permintaan Anda. Silakan muat ulang halaman atau hubungi admin sistem apabila masalah terus berlanjut.</p>
        </div>
    </div>
</div>