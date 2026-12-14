<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\Dokter[] $doctors */

use yii\helpers\Html;

$this->title = 'Tentang Kami';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="site-tentang">
    <div class="card mb-4">
        <div class="card-body p-4">
            <div class="row g-4 align-items-center">
                <div class="col-lg-8">
                    <div class="small text-primary fw-semibold mb-1">Tentang Y.A.I KLINIK</div>
                    <h1 class="h3 fw-bold mb-2">
                        Transformasi layanan klinik dari antre manual menuju satu sistem terpadu.
                    </h1>
                    <p class="text-body-secondary mb-0">
                        Y.A.I KLINIK hadir untuk menjawab empat tantangan klasik fasilitas kesehatan rawat jalan:
                        PasienBackend tidak perlu datang pagi hanya untuk mendaftar, antrean terkelola otomatis berbasis
                        kuota jam, dokter memantau jadwal harian secara langsung, dan hasil pemeriksaan tersimpan
                        aman di basis data.
                    </p>
                </div>
                <div class="col-lg-4">
                    <div class="bg-body-tertiary rounded-3 p-3 border">
                        <h2 class="h6 fw-bold mb-2">Lokasi &amp; Fasilitas Klinik</h2>
                        <p class="small text-body-secondary mb-3">
                            Jl. Salemba Raya No. 7A, Jakarta Pusat 10440. Dilengkapi poli aktif, ruang laboratorium
                            Medical Check-Up, ruang vaksinasi berstandar cold-chain, dan farmasi terpadu.
                        </p>
                        <?= Html::a('Jadwalkan Kunjungan', ['/jadwal-dokter/index2'], ['class' => 'btn btn-primary btn-sm w-100']) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-6 col-lg-3">
            <div class="card h-100">
                <div class="card-body">
                    <h2 class="h6 fw-bold">Registrasi &amp; Reservasi Online</h2>
                    <p class="small text-body-secondary mb-0">
                        Pasien dapat mendaftar akun dan memilih dokter, tanggal, serta jam konsultasi dari rumah.
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card h-100">
                <div class="card-body">
                    <h2 class="h6 fw-bold">Nomor &amp; Status Antrean Otomatis</h2>
                    <p class="small text-body-secondary mb-0">
                        Setiap reservasi menghasilkan nomor antrean unik dan dipantau dari Terjadwal hingga Selesai.
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card h-100">
                <div class="card-body">
                    <h2 class="h6 fw-bold">Portal Jadwal Dokter</h2>
                    <p class="small text-body-secondary mb-0">
                        Jadwal praktik dan kuota per slot jam ditampilkan transparan agar PasienBackend tidak menunggu lama.
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card h-100">
                <div class="card-body">
                    <h2 class="h6 fw-bold">Rekam Kunjungan Terjaga</h2>
                    <p class="small text-body-secondary mb-0">
                        Hasil pemeriksaan, diagnosis, dan resep tersimpan terstruktur serta terlindungi hak akses peran.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <h2 class="h4 fw-bold mb-3">Daftar Dokter &amp; Nomor STR Resmi</h2>
    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>ID Dokter</th>
                    <th>Nama Dokter</th>
                    <th>Spesialisasi</th>
                    <th>Nomor STR</th>
                    <th>Email</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php if ($doctors === []): ?>
                    <tr>
                        <td colspan="6" class="text-center text-body-secondary py-4">Belum ada data dokter terdaftar.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($doctors as $doc): ?>
                        <tr>
                            <td><?= (int) $doc->id_dokter ?></td>
                            <td class="fw-semibold"><?= Html::encode($doc->user->username ?? 'Dokter') ?></td>
                            <td><?= Html::encode($doc->spesialisasi ?: 'Dokter Umum') ?></td>
                            <td><code><?= Html::encode($doc->no_str ?? '-') ?></code></td>
                            <td><?= Html::encode($doc->user->email ?? '-') ?></td>
                            <td class="text-end">
                                <?= Html::a('Lihat Jadwal', ['/jadwal-dokter/index2', 'dokter_id' => $doc->id_dokter], ['class' => 'btn btn-outline-primary btn-sm']) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
