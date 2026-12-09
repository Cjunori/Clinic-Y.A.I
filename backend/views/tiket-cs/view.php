<?php

declare(strict_types=1);

use common\models\TiketCs;
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\TiketCs $model */

$this->title = 'Tiket CS #' . $model->id . ' — ' . $model->nama;
$this->params['breadcrumbs'][] = ['label' => 'Tiket Customer Service', 'url' => ['index2']];
$this->params['breadcrumbs'][] = 'Tiket #' . $model->id;
\yii\web\YiiAsset::register($this);
?>
<div class="tiket-cs-view">

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <h1 class="h3 fw-bold mb-0"><?= Html::encode($this->title) ?></h1>
        <div class="d-flex gap-2">
            <?= Html::a('Kembali', ['index2'], ['class' => 'btn btn-outline-secondary']) ?>
            <?= Html::a('Hapus', ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger',
                'data' => [
                    'confirm' => 'Apakah Anda yakin ingin menghapus tiket CS ini?',
                    'method' => 'post',
                ],
            ]) ?>
        </div>
    </div>

    <div class="yai-card p-4 mb-4">
        <?= DetailView::widget([
            'model' => $model,
            'attributes' => [
                'id',
                'nama',
                'email:email',
                'no_hp',
                'kategori',
                'pesan:ntext',
                'status',
                'created_at',
            ],
        ]) ?>
    </div>

    <div class="yai-card p-4">
        <h2 class="h5 fw-bold mb-3">Tindak Lanjut &amp; Balasan Admin Klinik</h2>
        <?php $form = ActiveForm::begin(); ?>

        <?= $form->field($model, 'status')->dropDownList(
            TiketCs::statusList(),
            ['class' => 'form-select']
        ) ?>

        <?= $form->field($model, 'balasan')->textarea([
            'rows' => 4,
            'placeholder' => 'Tulis balasan resmi untuk pasien...',
        ]) ?>

        <div class="form-group mt-3">
            <?= Html::submitButton('Simpan Balasan', ['class' => 'btn btn-success']) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>

</div>
