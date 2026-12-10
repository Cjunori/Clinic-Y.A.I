<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\Pasien $model */
/** @var bool $isNew */

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = $isNew ? 'Lengkapi Profil Pasien' : 'Profil Pasien';
$this->params['breadcrumbs'][] = ['label' => 'Portal', 'url' => ['antrean']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="portal-profil">
    <h1><?= Html::encode($this->title) ?></h1>

    <div class="card">
        <div class="card-body">
            <?php $form = ActiveForm::begin(); ?>

            <div class="row g-3">
                <div class="col-md-6">
                    <?= $form->field($model, 'nik')->input('number', [
                        'min' => 1,
                        'max' => 2147483647,
                        'readonly' => !$isNew,
                        'placeholder' => 'Contoh: 100001',
                    ]) ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($model, 'no_telp')->input('number', [
                        'min' => 0,
                        'max' => 2147483647,
                        'placeholder' => '081234567',
                    ]) ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($model, 'tgl_lahir')->input('date') ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($model, 'alamat')->textInput(['maxlength' => 32]) ?>
                </div>
            </div>

            <div class="form-group mt-3 d-flex gap-2">
                <?= Html::submitButton('Simpan Profil', ['class' => 'btn btn-success']) ?>
                <?= Html::a('Kembali', ['antrean'], ['class' => 'btn btn-outline-secondary']) ?>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>
