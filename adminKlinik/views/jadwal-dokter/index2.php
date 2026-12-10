<?php

declare(strict_types=1);

use common\adminKlinikModels\JadwalDokter;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var JadwalDokter[] $data */
/** @var common\adminKlinikModels\Dokter[] $dokterList */
/** @var string $tanggal */
/** @var string $selectedDokterId */

$this->title = 'Kelola Jadwal Dokter';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="jadwal-dokter-index">
  <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
    <div><h1 class="h3 fw-bold mb-1">Kelola Jadwal Dokter</h1><p class="text-body-secondary small mb-0">Jadwal praktik berdasarkan tanggal, layanan, dan kuota.</p></div>
    <div class="d-flex gap-2"><?= Html::a('Lihat Jadwal', ['lihat', 'tanggal' => $tanggal], ['class' => 'btn btn-outline-primary']) ?><?= Html::a('Tambah Jadwal', ['create'], ['class' => 'btn btn-success']) ?></div>
  </div>
  <?php foreach (['success' => 'success', 'error' => 'danger'] as $key => $style): ?><?php if (Yii::$app->session->hasFlash($key)): ?><div class="alert alert-<?= $style ?>"><?= Html::encode(Yii::$app->session->getFlash($key)) ?></div><?php endif; ?><?php endforeach; ?>
  <div class="yai-card p-3 mb-4">
    <?= Html::beginForm(['index2'], 'get', ['class' => 'row g-2 align-items-end']) ?>
      <div class="col-md-4"><label class="form-label small fw-semibold" for="filter-tanggal">Tanggal praktik</label><input class="form-control form-control-sm" type="date" id="filter-tanggal" name="tanggal" value="<?= Html::encode($tanggal) ?>"></div>
      <div class="col-md-5"><label class="form-label small fw-semibold" for="filter-dokter">Dokter</label><select class="form-select form-select-sm" id="filter-dokter" name="dokter_id"><option value="">Semua dokter</option><?php foreach ($dokterList as $dokter): ?><option value="<?= (int) $dokter->id_dokter ?>" <?= (string) $dokter->id_dokter === (string) $selectedDokterId ? 'selected' : '' ?>><?= Html::encode($dokter->labelLengkap) ?></option><?php endforeach; ?></select></div>
      <div class="col-md-3 d-flex gap-2"><?= Html::submitButton('Terapkan', ['class' => 'btn btn-yai-primary btn-sm']) ?><?= Html::a('Reset', ['index2'], ['class' => 'btn btn-outline-secondary btn-sm']) ?></div>
    <?= Html::endForm() ?>
  </div>
  <div class="yai-card p-3 p-md-4"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
    <thead><tr><th>Dokter</th><th>Poli / layanan</th><th>Tanggal</th><th>Jam</th><th>Kuota</th><th>Tersisa</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
    <tbody><?php if ($data === []): ?><tr><td colspan="8" class="text-center text-body-secondary py-4">Belum ada jadwal pada tanggal ini.</td></tr><?php else: ?><?php foreach ($data as $jadwal): ?><tr>
      <td><?= Html::encode($jadwal->dokter->user->username ?? 'Dokter') ?></td>
      <td><?= Html::encode($jadwal->layanan->poli->nama_poli ?? 'Poli') ?><div class="small text-body-secondary"><?= Html::encode($jadwal->layanan->nama_layanan ?? '') ?></div></td>
      <td><?= Yii::$app->formatter->asDate($jadwal->tanggal, 'php:d M Y') ?></td>
      <td><code><?= Html::encode(substr($jadwal->jam_mulai, 0, 5)) ?>–<?= Html::encode(substr($jadwal->jam_selesai, 0, 5)) ?></code></td>
      <td><?= (int) $jadwal->kuota ?></td><td><?= $jadwal->getSisaKuota() ?></td>
      <td><span class="badge <?= $jadwal->aktif ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' ?>"><?= $jadwal->aktif ? 'Aktif' : 'Nonaktif' ?></span></td>
      <td class="text-end text-nowrap"><?= Html::a('Ubah', ['update', 'id' => $jadwal->id_jadwal], ['class' => 'btn btn-primary btn-sm']) ?><?= Html::a($jadwal->aktif ? 'Nonaktifkan' : 'Aktifkan', ['toggle-aktif', 'id' => $jadwal->id_jadwal], ['class' => 'btn btn-outline-warning btn-sm ms-1', 'data' => ['method' => 'post']]) ?></td>
    </tr><?php endforeach; ?><?php endif; ?></tbody>
  </table></div></div>
</div>
