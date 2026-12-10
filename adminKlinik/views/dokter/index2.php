<?php

declare(strict_types=1);

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\adminKlinikModels\Dokter[] $data */

$this->title = 'Daftar Dokter';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="dokter-index">

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div>
            <h1 class="h3 fw-bold mb-1"><?= Html::encode($this->title) ?></h1>
            <p class="text-body-secondary small mb-0">
                Kelola data dokter klinik (akun user, nomor STR, dan spesialisasi).
            </p>
        </div>
        <div>
            <?= Html::a('<i class="fa-solid fa-plus me-1"></i> Tambah Dokter', ['create'], ['class' => 'btn btn-success']) ?>
        </div>
    </div>

    <div class="yai-card p-3 p-md-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>ID Dokter</th>
                        <th>Nama Dokter</th>
                        <th>Email</th>
                        <th>No. STR</th>
                        <th>Spesialisasi</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($data)): ?>
                        <tr>
                            <td colspan="6" class="text-center text-body-secondary py-4">
                                Belum ada data dokter terdaftar.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($data as $dokter): ?>
                            <tr>
                                <td><?= $dokter->id_dokter ?></td>
                                <td class="fw-semibold"><?= Html::encode($dokter->user->username ?? 'N/A') ?></td>
                                <td class="text-body-secondary"><?= Html::encode($dokter->user->email ?? '-') ?></td>
                                <td><code><?= Html::encode($dokter->no_str ?? '-') ?></code></td>
                                <td><?= Html::encode($dokter->spesialisasi ?? '-') ?></td>
                                <td class="text-end text-nowrap">
                                    <?= Html::a(
                                        '<i class="fa fa-pencil"></i>',
                                        ['update', 'id' => $dokter->id_dokter],
                                        ['class' => 'btn btn-primary btn-sm', 'title' => 'Ubah'],
                                    ) ?>
                                    <?= Html::a(
                                        '<i class="fa fa-eye"></i>',
                                        ['view', 'id' => $dokter->id_dokter],
                                        ['class' => 'btn btn-info btn-sm text-white', 'title' => 'Detail'],
                                    ) ?>
                                    <?= Html::a(
                                        '<i class="fa fa-trash"></i>',
                                        ['delete', 'id' => $dokter->id_dokter],
                                        [
                                            'class' => 'btn btn-danger btn-sm',
                                            'title' => 'Hapus',
                                            'data' => [
                                                'confirm' => 'Apakah Anda yakin ingin menghapus data dokter ini?',
                                                'method' => 'post',
                                            ],
                                        ],
                                    ) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
