<?php

declare(strict_types=1);

use yii\helpers\Html;

/** @var yii\web\View $this */

$this->title = 'Ubah Jadwal Dokter';
$this->params['breadcrumbs'][] = ['label' => 'Jadwal Dokter', 'url' => ['index2', 'tanggal' => $model->tanggal]];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="jadwal-dokter-update"><h1 class="h3 fw-bold mb-3"><?= Html::encode($this->title) ?></h1><?= $this->render('_form', ['model' => $model, 'dokterItems' => $dokterItems, 'layananItems' => $layananItems]) ?></div>
