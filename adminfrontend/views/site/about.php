<?php

/** @var yii\web\View $this */

use yii\helpers\Html;

$this->title = 'Tentang Petugas Pendaftaran';
?>
<div class="site-about pendaftaran-page">
    <div class="pendaftaran-hero">
        <span class="pendaftaran-badge">Petugas Pendaftaran</span>
        <h1><?= Html::encode($this->title) ?></h1>
        <p>Halaman informasi layanan dan tugas operasional petugas pendaftaran Klinik Y.A.I.</p>
    </div>

    <div class="pendaftaran-grid">
        <div class="pendaftaran-card">
            <h3>Peran Layanan</h3>
            <p>Menangani registrasi pasien baru maupun lama, pencatatan data kunjungan, serta koordinasi antrean layanan klinik.</p>
        </div>

        <div class="pendaftaran-card">
            <h3>Alur Pendaftaran</h3>
            <p>Verifikasi identitas pasien, pembuatan atau pencarian nomor rekam medis, dan penjadwalan pemeriksaan sesuai poli tujuan.</p>
        </div>
    </div>
</div>