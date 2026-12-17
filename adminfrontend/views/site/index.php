<?php

/** @var yii\web\View $this */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Dashboard Petugas Pendaftaran - Klinik Y.A.I';
?>
<div class="site-index pendaftaran-page">
    <div class="pendaftaran-hero">
        <span class="pendaftaran-badge">Petugas Pendaftaran</span>
        <h1>Selamat Datang, Petugas Pendaftaran</h1>
        <p>Kelola pendaftaran pasien, antrean kunjungan, dan data administrasi harian klinik dengan cepat dan tertib.</p>
        <?= Html::a('Form Pendaftaran Pasien', ['site/index'], ['class' => 'pendaftaran-btn']) ?>
        <?= Html::a('Logout', ['site/logout'], [
            'class' => 'pendaftaran-btn',
            'data' => [
                'method' => 'post',
            ],
        ]) ?>
    </div>

    <div class="pendaftaran-grid">
        <div class="pendaftaran-card">
            <h3>Pendaftaran Pasien Baru</h3>
            <p>Input identitas pasien baru, riwayat awal, dan pembuatan nomor rekam medis sebelum masuk ke antrean poli.</p>
            <a href="<?= Url::to(['site/index']) ?>" class="pendaftaran-btn">Mulai Daftar</a>
        </div>

        <div class="pendaftaran-card">
            <h3>Antrean & Jadwal Kunjungan</h3>
            <p>Pantau daftar pasien terdaftar hari ini, status pemeriksaan, serta pembagian antrean ke dokter atau layanan terkait.</p>
            <a href="<?= Url::to(['site/index']) ?>" class="pendaftaran-btn">Lihat Antrean</a>
        </div>

        <div class="pendaftaran-card">
            <h3>Data Pasien Terdaftar</h3>
            <p>Cari dan perbarui data kontak atau administrasi pasien lama untuk mempercepat proses registrasi ulang.</p>
            <a href="<?= Url::to(['site/index']) ?>" class="pendaftaran-btn">Cari Pasien</a>
        </div>
    </div>
</div>