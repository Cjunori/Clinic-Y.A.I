<?php

declare(strict_types=1);

use common\adminKlinikModels\JadwalDokter;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var JadwalDokter[] $data */
/** @var string $tanggal */
/** @var common\adminKlinikModels\Dokter[] $dokterList */
/** @var string $selectedDokterId */

$this->title = 'Lihat Jadwal Dokter';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="jadwal-dokter-lihat">
  <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3"><div><h1 class="h3 fw-bold mb-1">Lihat Jadwal Dokter</h1><p class="text-body-secondary small">Jadwal dan sisa kuota untuk tanggal <?= Html::encode(Yii::$app->formatter->asDate($tanggal, 'php:d M Y')) ?>.</p></div><?= Html::a('Kelola Jadwal', ['index2', 'tanggal' => $tanggal], ['class' => 'btn btn-yai-primary']) ?></div>
  <div class="yai-card p-3 mb-4"><?= Html::beginForm(['lihat'], 'get', ['class' => 'row g-2 align-items-end']) ?>
    <div class="col-md-4"><label class="form-label small fw-semibold" for="lihat-tanggal">Tanggal praktik</label><input class="form-control form-control-sm" id="lihat-tanggal" type="date" name="tanggal" value="<?= Html::encode($tanggal) ?>"></div>
    <div class="col-md-5"><label class="form-label small fw-semibold" for="lihat-dokter">Dokter</label><select class="form-select form-select-sm" id="lihat-dokter" name="dokter_id"><option value="">Semua dokter</option><?php foreach ($dokterList as $dokter): ?><option value="<?= (int) $dokter->id_dokter ?>" <?= (string) $dokter->id_dokter === (string) $selectedDokterId ? 'selected' : '' ?>><?= Html::encode($dokter->labelLengkap) ?></option><?php endforeach; ?></select></div>
    <div class="col-md-3"><?= Html::submitButton('Tampilkan', ['class' => 'btn btn-yai-primary btn-sm']) ?></div>
  <?= Html::endForm() ?></div>
  <div class="yai-card p-3 p-md-4"><div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead><tr><th>Dokter</th><th>Poli / layanan</th><th>Jam praktik</th><th>Kuota</th><th>Terisi</th><th>Sisa</th><th>Status</th></tr></thead><tbody>
    <?php if ($data === []): ?><tr><td colspan="7" class="text-center text-body-secondary py-4">Tidak ada jadwal aktif pada tanggal ini.</td></tr><?php else: ?><?php foreach ($data as $jadwal): ?><tr><td><?= Html::encode($jadwal->dokter->user->username ?? 'Dokter') ?></td><td><?= Html::encode($jadwal->layanan->poli->nama_poli ?? 'Poli') ?><div class="small text-body-secondary"><?= Html::encode($jadwal->layanan->nama_layanan ?? '') ?></div></td><td><code><?= Html::encode(substr($jadwal->jam_mulai, 0, 5)) ?>–<?= Html::encode(substr($jadwal->jam_selesai, 0, 5)) ?></code></td><td><?= (int) $jadwal->kuota ?></td><td><?= $jadwal->getTerisi() ?></td><td class="fw-bold"><?= $jadwal->getSisaKuota() ?></td><td><?= $jadwal->getSisaKuota() ? 'Tersedia' : 'Penuh' ?></td></tr><?php endforeach; ?><?php endif; ?>
  </tbody></table></div></div>
</div>
