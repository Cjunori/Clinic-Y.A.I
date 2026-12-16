<?php

use yii\bootstrap5\Html;

$this->title = 'Portal Petugas - Klinik Y.A.I';
?>
<div class="site-index">
    <div class="hero-banner p-5 mb-4 rounded-4 text-white shadow-sm">
        <div class="container-fluid py-2">
            <h1 class="display-6 fw-bold">Portal Petugas Klinik Y.A.I</h1>
            <p class="hero-lead fs-6 mb-4">
                Sistem pelayanan administrasi loket, pendaftaran pasien baru, dan pengelolaan antrean klinik.
            </p>
            <?php if (Yii::$app->user->isGuest): ?>
                <?= Html::a('Masuk ke Akun Petugas', ['/site/login'], ['class' => 'btn btn-light text-primary fw-semibold px-4 py-2']) ?>
            <?php else: ?>
                <?= Html::a('+ Registrasi Pasien Baru', ['/pasien/create'], ['class' => 'btn btn-light text-primary fw-semibold px-4 py-2 me-2']) ?>
                <?= Html::a('Lihat Data Pasien', ['/pasien/index'], ['class' => 'btn btn-outline-light fw-semibold px-4 py-2']) ?>
            <?php endif; ?>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card form-card extension-card border-0 h-100 p-4">
                <h5 class="fw-bold" style="color: #0284C7;">1. Pendaftaran Pasien</h5>
                <p class="text-muted small mb-3">
                    Daftarkan akun pasien baru yang datang langsung ke meja administrasi klinik.
                </p>
                <?= Html::a('Buka Form Pasien →', ['/pasien/create'], ['class' => 'btn btn-yii btn-sm text-white mt-auto align-self-start px-3']) ?>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card form-card extension-card border-0 h-100 p-4">
                <h5 class="fw-bold" style="color: #0284C7;">2. Data &amp; Rekam Pasien</h5>
                <p class="text-muted small mb-3">
                    Cari, periksa detail, dan kelola daftar pasien terdaftar di Klinik Y.A.I.
                </p>
                <?= Html::a('Lihat Daftar Pasien →', ['/pasien/index'], ['class' => 'btn btn-yii btn-sm text-white mt-auto align-self-start px-3']) ?>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card form-card extension-card border-0 h-100 p-4">
                <h5 class="fw-bold" style="color: #0284C7;">3. Akun Petugas</h5>
                <p class="text-muted small mb-3">
                    Kelola akses masuk petugas loket klinik untuk keamanan pencatatan data.
                </p>
                <?= Html::a('Registrasi Petugas →', ['/site/signup'], ['class' => 'btn btn-yii btn-sm text-white mt-auto align-self-start px-3']) ?>
            </div>
        </div>
    </div>
</div>