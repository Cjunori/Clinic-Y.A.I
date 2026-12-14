<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var string $today */
/** @var int $dokterCount */
/** @var array{total_reservasi:int,menunggu:int,diperiksa:int,selesai:int} $todayStats */
/** @var common\models\Reservasi[] $activeQueue */
/** @var common\models\Dokter[] $doctors */

use yii\helpers\Html;

$this->title = 'Beranda - Y.A.I KLINIK';
$isGuest = Yii::$app->user->isGuest;
?>
<div class="site-index">
    <!-- Banner Beranda -->
    <div class="dashboard-banner text-white rounded-4 p-4 p-lg-5 mb-4">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <div class="small text-uppercase fw-semibold opacity-75 mb-1">
                    Klinik Terpadu · Jakarta Pusat · Reservasi Antrean Digital
                </div>
                <h1 class="fw-bold mb-2">
                    Pendaftaran klinik tertib dengan jadwal dokter pasti.
                </h1>
                <p class="opacity-75 mb-3">
                    Y.A.I KLINIK menggantikan antrean manual dengan reservasi berbasis jam praktik.
                    Pilih dokter, amankan kuota waktu Anda dalam tiga langkah, dan pantau nomor antrean
                    secara langsung sebelum tiba di klinik.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <?= Html::a(
                        'Buat Janji Temu',
                        ['/jadwal-dokter/index2'],
                        ['class' => 'btn btn-light fw-semibold'],
                    ) ?>
                    <?= Html::a(
                        $isGuest ? 'Masuk / Daftar Pasien' : 'Buka Portal Saya',
                        [$isGuest ? '/site/login' : '/portal/antrean'],
                        ['class' => 'btn btn-outline-light fw-semibold'],
                    ) ?>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card text-body">
                    <div class="card-header fw-semibold d-flex justify-content-between align-items-center">
                        <span>Pantauan Antrean Hari Ini</span>
                        <span class="small text-body-secondary"><?= Html::encode($today) ?></span>
                    </div>
                    <div class="card-body">
                        <?php if ($activeQueue === []): ?>
                            <p class="text-body-secondary small mb-0">
                                Belum ada antrean aktif saat ini. Silakan buat reservasi jadwal konsultasi.
                            </p>
                        <?php else: ?>
                            <ul class="list-group list-group-flush">
                                <?php foreach ($activeQueue as $q): ?>
                                    <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                                        <div>
                                            <div class="fw-semibold small">
                                                <?= Html::encode($q->getNomorAntreanFormatted()) ?>
                                                · <?= Html::encode($q->jadwal->layanan->poli->nama_poli ?? 'Poli') ?>
                                            </div>
                                            <div class="text-body-secondary small">
                                                <?= Html::encode($q->jadwal->dokter->user->username ?? 'Dokter') ?>
                                                · <?= Html::encode(substr((string) ($q->jadwal->jam_mulai ?? ''), 0, 5)) ?>
                                            </div>
                                        </div>
                                        <span class="badge <?= $q->getBadgeClass() ?>">
                                            <?= Html::encode($q->getStatusLabel()) ?>
                                        </span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                    <div class="card-footer small d-flex justify-content-between align-items-center">
                        <span class="text-body-secondary">07.30 – 20.00 WIB</span>
                        <?= Html::a('Lihat Slot Tersedia', ['/jadwal-dokter/index2']) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Ringkasan Statistik Klinik -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="small text-body-secondary">Dokter Praktik Aktif</div>
                    <div class="fs-4 fw-bold"><?= $dokterCount ?> Dokter</div>
                    <div class="small text-body-secondary">Umum, Dalam, Anak &amp; Gigi</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="small text-body-secondary">Reservasi Hari Ini</div>
                    <div class="fs-4 fw-bold"><?= $todayStats['total_reservasi'] ?> Pasien</div>
                    <div class="small text-body-secondary">Terdaftar online &amp; loket</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="small text-body-secondary">Menunggu / Diperiksa</div>
                    <div class="fs-4 fw-bold text-primary"><?= $todayStats['menunggu'] + $todayStats['diperiksa'] ?> Antrean</div>
                    <div class="small text-body-secondary">Pembaruan status langsung</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="small text-body-secondary">Jam Layanan Klinik</div>
                    <div class="fs-4 fw-bold">07.30 – 20.00</div>
                    <div class="small text-body-secondary">Buka setiap hari (WIB)</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Layanan Unggulan Klinik -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2 class="h4 fw-bold mb-0">Layanan Unggulan Klinik</h2>
            <p class="text-body-secondary small mb-0">Perawatan medis preventif dan konsultasi spesialis dalam satu atap.</p>
        </div>
        <?= Html::a('Cek Jadwal Dokter', ['/jadwal-dokter/index2'], ['class' => 'btn btn-outline-primary btn-sm']) ?>
    </div>
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body d-flex flex-column justify-content-between">
                    <div>
                        <div class="small text-body-secondary mb-1">01. Pemeriksaan Preventif</div>
                        <h3 class="h5 fw-bold">Medical Check-Up Terpadu</h3>
                        <p class="small text-body-secondary">
                            Pemeriksaan darah lengkap, profil lipid, gula darah puasa, fungsi hati &amp; ginjal, serta EKG jantung.
                        </p>
                    </div>
                    <div class="d-flex gap-2">
                        <?= Html::a('Detail Medcheck', ['/layanan/medcheck'], ['class' => 'btn btn-primary btn-sm']) ?>
                        <?= Html::a('Buat Janji', ['/jadwal-dokter/index2'], ['class' => 'btn btn-outline-secondary btn-sm']) ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body d-flex flex-column justify-content-between">
                    <div>
                        <div class="small text-body-secondary mb-1">02. Imunisasi &amp; Proteksi</div>
                        <h3 class="h5 fw-bold">Vaksinasi Dewasa &amp; Anak</h3>
                        <p class="small text-body-secondary">
                            Tersedia vaksin Influenza Kuadrivalen, HPV, Hepatitis B, Meningitis perjalanan, dan imunisasi anak.
                        </p>
                    </div>
                    <div class="d-flex gap-2">
                        <?= Html::a('Detail Vaksin', ['/layanan/vaksin'], ['class' => 'btn btn-primary btn-sm']) ?>
                        <?= Html::a('Buat Janji', ['/jadwal-dokter/index2'], ['class' => 'btn btn-outline-secondary btn-sm']) ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body d-flex flex-column justify-content-between">
                    <div>
                        <div class="small text-body-secondary mb-1">03. Poli Harian</div>
                        <h3 class="h5 fw-bold">Poli Umum &amp; Spesialis</h3>
                        <p class="small text-body-secondary">
                            Konsultasi terjadwal dengan pembatasan kuota per jam untuk Poli Umum, Gigi, Anak, dan Penyakit Dalam.
                        </p>
                    </div>
                    <div class="d-flex gap-2">
                        <?= Html::a('Detail Poli', ['/layanan/poli'], ['class' => 'btn btn-primary btn-sm']) ?>
                        <?= Html::a('Pilih Dokter', ['/jadwal-dokter/index2'], ['class' => 'btn btn-outline-secondary btn-sm']) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Alur Reservasi Tiga Langkah -->
    <div class="card mb-4">
        <div class="card-header fw-bold">Alur Reservasi Tiga Langkah</div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="fw-bold text-primary">01. Pilih Dokter &amp; Tanggal</div>
                    <p class="small text-body-secondary mb-0">
                        Lihat daftar dokter aktif sesuai poli atau layanan yang Anda butuhkan, lalu tentukan tanggal kunjungan.
                    </p>
                </div>
                <div class="col-md-4">
                    <div class="fw-bold text-primary">02. Pilih Jam &amp; Isi Keluhan</div>
                    <p class="small text-body-secondary mb-0">
                        Sistem mengecek kuota jam secara otomatis. Jam yang penuh ditolak sebelum disimpan agar jadwal tetap tepat waktu.
                    </p>
                </div>
                <div class="col-md-4">
                    <div class="fw-bold text-primary">03. Terima Tiket &amp; Nomor Antrean</div>
                    <p class="small text-body-secondary mb-0">
                        Dapatkan kode booking dan nomor antrean otomatis. Pantau status atau ubah jadwal melalui Portal Pasien.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Tim Medis -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2 class="h4 fw-bold mb-0">Tim Medis Y.A.I KLINIK</h2>
            <p class="text-body-secondary small mb-0">Dokter yang siap melayani Anda.</p>
        </div>
        <?= Html::a('Lihat Semua Jadwal', ['/jadwal-dokter/index2'], ['class' => 'btn btn-outline-primary btn-sm']) ?>
    </div>
    <div class="row g-3 mb-4">
        <?php if ($doctors === []): ?>
            <div class="col-12">
                <div class="alert alert-info mb-0">Belum ada data dokter yang terdaftar.</div>
            </div>
        <?php else: ?>
            <?php foreach ($doctors as $doc): ?>
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100">
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div>
                                <div class="small text-body-secondary">STR: <?= Html::encode($doc->no_str ?? '-') ?></div>
                                <h3 class="h6 fw-bold mt-1 mb-1"><?= Html::encode($doc->user->username ?? 'Dokter') ?></h3>
                                <div class="small text-primary mb-2"><?= Html::encode($doc->spesialisasi ?: 'Dokter Umum') ?></div>
                            </div>
                            <?= Html::a(
                                'Buat Janji',
                                ['/jadwal-dokter/index2', 'dokter_id' => $doc->id_dokter],
                                ['class' => 'btn btn-outline-primary btn-sm'],
                            ) ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- CTA Customer Service -->
    <div class="card">
        <div class="card-body d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <h3 class="h6 fw-bold mb-1">Privasi Rekam Medis &amp; Bantuan Pasien</h3>
                <p class="small text-body-secondary mb-0">
                    Seluruh kata sandi terenkripsi dan hasil pemeriksaan hanya dapat diakses oleh PasienBackend bersangkutan serta dokter pemeriksa.
                </p>
            </div>
            <?= Html::a('Hubungi Customer Service', ['/customer-service/index2'], ['class' => 'btn btn-primary text-nowrap']) ?>
        </div>
    </div>
</div>
