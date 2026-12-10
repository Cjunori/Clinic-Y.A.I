<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\JadwalDokter $model */

use yii\helpers\Html;
use yii\widgets\DetailView;

$this->title = 'Detail Jadwal #' . $model->id_jadwal;
$this->params['breadcrumbs'][] = ['label' => 'Jadwal dan Dokter', 'url' => ['index2']];
$this->params['breadcrumbs'][] = $this->title;
$sisa = $model->getSisaKuota();
?>
<div class="jadwal-dokter-view">
    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?php if ($sisa > 0 && (int) $model->aktif === 1): ?>
            <?= Html::a('Buat Reservasi pada Slot Ini', ['reservasi', 'id' => $model->id_jadwal], ['class' => 'btn btn-success']) ?>
        <?php endif; ?>
        <?= Html::a('Kembali ke Daftar Jadwal', ['index2'], ['class' => 'btn btn-outline-secondary']) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            [
                'label' => 'Dokter',
                'value' => $model->dokter->user->username ?? '-',
            ],
            [
                'label' => 'Spesialisasi',
                'value' => $model->dokter->spesialisasi ?: 'Dokter Umum',
            ],
            [
                'label' => 'Poli',
                'value' => $model->layanan->poli->username_poli ?? '-',
            ],
            [
                'label' => 'Layanan',
                'value' => $model->layanan->username_layanan ?? '-',
            ],
            [
                'attribute' => 'tanggal',
                'value' => Yii::$app->formatter->asDate($model->tanggal, 'php:d M Y'),
            ],
            [
                'label' => 'Jam Praktik',
                'value' => substr($model->jam_mulai, 0, 5) . ' - ' . substr($model->jam_selesai, 0, 5) . ' WIB',
            ],
            'kuota',
            [
                'label' => 'Terisi',
                'value' => $model->getTerisi(),
            ],
            [
                'label' => 'Sisa Kuota',
                'value' => $sisa,
            ],
        ],
    ]) ?>
</div>
