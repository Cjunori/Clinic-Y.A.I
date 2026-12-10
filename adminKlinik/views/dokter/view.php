<?php

declare(strict_types=1);

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\adminKlinikModels\Dokter $model */

$this->title = ($model->user->username ?? 'Dokter #' . $model->id_dokter);
$this->params['breadcrumbs'][] = ['label' => 'Dokter', 'url' => ['index2']];
$this->params['breadcrumbs'][] = 'Detail #' . $model->id_dokter;
\yii\web\YiiAsset::register($this);
?>
<div class="dokter-view">

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <h1 class="h3 fw-bold mb-0"><?= Html::encode($this->title) ?></h1>
        <div class="d-flex gap-2">
            <?= Html::a('Ubah', ['update', 'id' => $model->id_dokter], ['class' => 'btn btn-primary']) ?>
            <?= Html::a('Hapus', ['delete', 'id' => $model->id_dokter], [
                'class' => 'btn btn-danger',
                'data' => [
                    'confirm' => 'Apakah Anda yakin ingin menghapus data dokter ini?',
                    'method' => 'post',
                ],
            ]) ?>
        </div>
    </div>

    <div class="yai-card p-4">
        <?= DetailView::widget([
            'model' => $model,
            'attributes' => [
                'id_dokter',
                [
                    'label' => 'Nama Dokter (Username)',
                    'value' => $model->user->username ?? '-',
                ],
                [
                    'label' => 'Email',
                    'value' => $model->user->email ?? '-',
                ],
                'no_str',
                'spesialisasi',
            ],
        ]) ?>
    </div>

</div>
