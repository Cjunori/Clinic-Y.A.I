<?php

declare(strict_types=1);

use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */

$this->title = 'Tentang Portal Dokter - Clinic Y.A.I';
?>
<div class="site-about">
    <div class="dokter-hero">
        <span class="dokter-badge">Profil & Informasi</span>
        <h1>Tentang Portal Dokter</h1>
        <p>
            Halaman ini membantu dokter melihat ringkasan layanan klinik, alur penggunaan portal,
            serta informasi operasional yang terhubung dengan sistem Clinic Y.A.I.
        </p>
        <?= Html::a('Kembali ke Beranda', ['site/index'], ['class' => 'dokter-btn']) ?>
    </div>

    <div class="dokter-grid">
        <div class="dokter-card">
            <h3>Tujuan Halaman</h3>
            <p>
                Menyediakan informasi singkat mengenai fungsi modul dokter dan panduan alur kerja harian
                di lingkungan klinik.
            </p>
        </div>

        <div class="dokter-card">
            <h3>Akses Cepat</h3>
            <p>
                Butuh bantuan teknis atau ingin menyampaikan catatan ke pihak pengelola klinik?
            </p>
            <a href="<?= Url::to(['site/contact']) ?>" class="dokter-btn">Buka Halaman Kontak</a>
        </div>
    </div>
</div>