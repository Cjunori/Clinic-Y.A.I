<?php

declare(strict_types=1);

use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var array<int, array{hari: string, poli: string, jam: string, status: string}> $jadwalPraktik */

$this->title = 'Jadwal Praktik Dokter - Clinic Y.A.I';
?>
<div class="site-jadwal">
    <div class="dokter-hero">
        <span class="dokter-badge">Jadwal & Pelayanan</span>
        <h1>Jadwal Praktik Dokter</h1>
        <p>
            Daftar jadwal praktik dan sesi pelayanan klinik yang tersedia untuk dokter di Clinic Y.A.I.
        </p>
        <?= Html::a('Kembali ke Beranda', ['site/index'], ['class' => 'dokter-btn']) ?>
    </div>

    <div class="dokter-card mb-4">
        <h3>Ringkasan Jadwal Praktik</h3>
        <p class="mb-3">
            Pastikan kehadiran dan kesiapan sesi sesuai jadwal yang tertera di bawah ini.
        </p>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Hari</th>
                        <th>Poli / Layanan</th>
                        <th>Jam Praktik</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($jadwalPraktik as $item): ?>
                        <tr>
                            <td><?= Html::encode($item['hari']) ?></td>
                            <td><?= Html::encode($item['poli']) ?></td>
                            <td><?= Html::encode($item['jam']) ?></td>
                            <td><?= Html::encode($item['status']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="dokter-grid">
        <div class="dokter-card">
            <h3>Perubahan atau Tukar Jadwal</h3>
            <p>
                Jika berhalangan hadir atau perlu mengajukan perubahan jam praktik, segera hubungi bagian
                administrasi klinik.
            </p>
            <a href="<?= Url::to(['site/contact']) ?>" class="dokter-btn">Hubungi Admin</a>
        </div>

        <div class="dokter-card">
            <h3>Informasi Portal</h3>
            <p>
                Lihat ringkasan profil dan informasi layanan portal dokter melalui halaman tentang.
            </p>
            <a href="<?= Url::to(['site/about']) ?>" class="dokter-btn">Tentang Portal</a>
        </div>
    </div>
</div>