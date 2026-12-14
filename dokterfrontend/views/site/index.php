<?php

declare(strict_types=1);

use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */

$this->title = 'Portal Dokter - Clinic Y.A.I';
?>
<div class="site-index">
    <div class="dokter-hero">
        <span class="dokter-badge">Portal Dokter</span>
        <h1>Selamat Datang, Dokter</h1>
        <p>Kelola jadwal praktik, daftar antrean pasien, dan catatan pemeriksaan harian dari satu halaman.</p>
        <?= Html::a('Lihat Profil', ['site/about'], ['class' => 'dokter-btn']) ?>
    </div>

    <div class="dokter-grid">
        <div class="dokter-card">
            <h3>Jadwal Praktik</h3>
            <p>Cek jam pelayanan poli dan ketersediaan sesi konsultasi hari ini.</p>
            <a href="<?= Url::to(['site/jadwal']) ?>" class="dokter-btn">Buka Jadwal</a>
        </div>

        <div class="dokter-card">
            <h3>Kontak Klinik</h3>
            <p>Hubungi admin atau bagian operasional klinik jika ada perubahan jadwal.</p>
            <a href="<?= Url::to(['site/contact']) ?>" class="dokter-btn">Hubungi Admin</a>
        </div>
    </div>
</div>