<?php

use yii\bootstrap5\Html;
use yii\grid\GridView;

$this->title = 'Daftar Pasien - Clinic Y.A.I';
?>

<div class="pasien-index mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3><?= Html::encode($this->title) ?></h3>
        <?= Html::a('+ Tambah Pasien Baru', ['create'], ['class' => 'btn btn-info text-white']) ?>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn'],
                    'username',
                    'email:email',
                    [
                        'attribute' => 'status',
                        'value' => function ($model) {
                            return $model->status == 10 ? 'Aktif' : 'Non-Aktif';
                        },
                    ],
                    [
                        'class' => 'yii\grid\ActionColumn',
                        'template' => '{view} {delete}',
                    ],
                ],
            ]); ?>
        </div>
    </div>
</div>