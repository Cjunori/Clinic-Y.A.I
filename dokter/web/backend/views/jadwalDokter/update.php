<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var backend\models\JadwalDokter $model */

$this->title = 'Update Jadwal Dokter: ' . $model->id_jadwal;
$this->params['breadcrumbs'][] = ['label' => 'Jadwal Dokters', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_jadwal, 'url' => ['view', 'id_jadwal' => $model->id_jadwal]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="jadwal-dokter-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
