<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\PetugasPendaftaran $model */

$this->title = 'Update Petugas Pendaftaran: ' . $model->id_petugas;
$this->params['breadcrumbs'][] = ['label' => 'Petugas Pendaftarans', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_petugas, 'url' => ['view', 'id_petugas' => $model->id_petugas]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="petugas-pendaftaran-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
