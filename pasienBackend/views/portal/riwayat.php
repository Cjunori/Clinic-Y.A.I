<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\Pasien|null $PasienBackend */
/** @var common\models\Reservasi[] $visits */

use yii\helpers\Html;

$this->title = 'Riwayat Kunjungan & Pemeriksaan';
$this->params['breadcrumbs'][] = ['label' => 'Portal', 'url' => ['antrean']];
$this->params['breadcrumbs'][] = 'Riwayat';
?>
<div class="portal-riwayat">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h1 class="h3 fw-bold mb-1">Riwayat Kunjungan &amp; Hasil Pemeriksaan Dokter</h1>
            <p class="text-body-secondary small mb-0">
                Rekam pemeriksaan, diagnosis, tindakan medis, dan resep dokter untuk kunjungan Anda yang telah selesai.
            </p>
        </div>
        <?= Html::a('Antrean &amp; Reservasi', ['antrean'], ['class' => 'btn btn-outline-primary btn-sm']) ?>
    </div>

    <?php if ($PasienBackend === null): ?>
        <div class="alert alert-warning">
            Profil PasienBackend Anda belum lengkap. <?= Html::a('Lengkapi Profil Pasien', ['profil'], ['class' => 'alert-link']) ?>.
        </div>
    <?php elseif ($visits === []): ?>
        <div class="card">
            <div class="card-body text-center text-body-secondary py-5">
                Belum ada catatan hasil pemeriksaan dokter pada akun Anda.
            </div>
        </div>
    <?php else: ?>
        <div class="d-flex flex-column gap-3">
            <?php foreach ($visits as $visit): ?>
                <?php $rekam = $visit->rekamMedis[0] ?? null; ?>
                <div class="card">
                    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div>
                            <strong><?= Html::encode($visit->jadwal->dokter->user->username ?? 'Dokter') ?></strong>
                            · <?= Html::encode($visit->jadwal->layanan->poli->nama_poli ?? 'Poli') ?>
                            <div class="small text-body-secondary">
                                Tanggal: <?= Html::encode(Yii::$app->formatter->asDate($visit->jadwal->tanggal ?? '', 'php:d M Y')) ?>
                                (<?= Html::encode(substr((string) ($visit->jadwal->jam_mulai ?? ''), 0, 5)) ?>–<?= Html::encode(substr((string) ($visit->jadwal->jam_selesai ?? ''), 0, 5)) ?> WIB)
                                · Kode: <code><?= Html::encode($visit->kode_antrian) ?></code>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-success">Selesai Diperiksa</span>
                            <?= Html::a('Detail', ['view', 'id' => $visit->id_reservasi], ['class' => 'btn btn-outline-secondary btn-sm']) ?>
                        </div>
                    </div>
                    <div class="card-body">
                        <?php if ($rekam === null): ?>
                            <p class="small text-body-secondary mb-0">
                                Kunjungan selesai. Catatan rekam medis detail belum ditambahkan oleh dokter.
                            </p>
                        <?php else: ?>
                            <div class="row g-3 small">
                                <div class="col-md-6">
                                    <div class="text-body-secondary">Catatan Pemeriksaan</div>
                                    <div class="fw-semibold"><?= nl2br(Html::encode($rekam->catatan_pemeriksaan)) ?></div>
                                </div>
                                <div class="col-md-6">
                                    <div class="text-body-secondary">Diagnosis Dokter</div>
                                    <div class="fw-semibold"><?= Html::encode($rekam->diagnosis ?: '-') ?></div>
                                </div>
                                <div class="col-md-6">
                                    <div class="text-body-secondary">Tindakan</div>
                                    <div><?= nl2br(Html::encode($rekam->tindakan ?: '-')) ?></div>
                                </div>
                                <div class="col-md-6">
                                    <div class="text-body-secondary">Resep</div>
                                    <div><?= nl2br(Html::encode($rekam->resep ?: '-')) ?></div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
