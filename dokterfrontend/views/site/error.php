<?php

declare(strict_types=1);

use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var string $name */
/** @var string $message */
/** @var \Throwable|null $exception */

$this->title = $name ?: 'Terjadi Kesalahan - Clinic Y.A.I';
?>
<div class="site-error">
    <div class="dokter-hero">
        <span class="dokter-badge">Pemberitahuan Sistem</span>
        <h1><?= Html::encode($name ?: 'Terjadi Kesalahan') ?></h1>
        <p><?= nl2br(Html::encode($message)) ?></p>
        <?= Html::a('Kembali ke Beranda', ['site/index'], ['class' => 'dokter-btn']) ?>
    </div>

    <div class="dokter-grid">
        <div class="dokter-card">
            <h3>Informasi Kesalahan</h3>
            <p>
                Permintaan yang kamu akses tidak dapat diproses saat ini. Pastikan alamat tujuan benar atau
                coba muat ulang halaman.
            </p>
            <p class="mt-3 text-muted small">
                Apabila masalah terus berlanjut saat pengujian, periksa log aplikasi atau konfigurasi pada
                <em>controller</em>, <em>model</em>, maupun <em>view</em> terkait.
            </p>
        </div>

        <div class="dokter-card">
            <h3>Navigasi Cepat</h3>
            <p>
                Kamu bisa kembali ke halaman utama atau menghubungi bagian terkait jika butuh bantuan.
            </p>
            <a href="<?= Url::to(['site/index']) ?>" class="dokter-btn">Ke Halaman Utama</a>
            <a href="<?= Url::to(['site/contact']) ?>" class="dokter-btn">Kontak Klinik</a>
        </div>
    </div>
</div>