<?php

use yii\bootstrap5\Html;
use yii\widgets\DetailView;

$this->title = 'Detail Pasien: ' . $model->username;
?>

<div class="pasien-view mt-4" style="max-width: 600px;">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3><?= Html::encode($this->title) ?></h3>
        <div>
            <?= Html::a('Kembali', ['index'], ['class' => 'btn btn-secondary']) ?>
            <?= Html::a('Hapus', ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger',
                'data' => [
                    'confirm' => 'Yakin ingin menghapus data pasien ini?',
                    'method' => 'post',
                ],
            ]) ?>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <?= DetailView::widget([
                'model' => $model,
                'attributes' => [
                    'id',
                    'username',
                    'email:email',
                    [
                        'attribute' => 'status',
                        'value' => $model->status == 10 ? 'Aktif' : 'Non-Aktif',
                    ],
                    'created_at:datetime',
                ],
            ]) ?>
        </div>
    </div>
</div>