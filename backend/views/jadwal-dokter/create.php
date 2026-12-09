<?php

declare(strict_types=1);

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\JadwalDokter $model */

$this->title = 'Tambah Jadwal Dokter';
$this->params['breadcrumbs'][] = ['label' => 'Kelola Jadwal Dokter', 'url' => ['index2']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="jadwal-dokter-create">

    <h1 class="h3 fw-bold mb-3"><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
