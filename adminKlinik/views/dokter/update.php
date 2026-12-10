<?php

declare(strict_types=1);

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\adminKlinikModels\Dokter $model */

$this->title = 'Ubah Dokter #' . $model->id_dokter;
$this->params['breadcrumbs'][] = ['label' => 'Dokter', 'url' => ['index2']];
$this->params['breadcrumbs'][] = ['label' => 'Dokter #' . $model->id_dokter, 'url' => ['view', 'id' => $model->id_dokter]];
$this->params['breadcrumbs'][] = 'Ubah';
?>
<div class="dokter-update">

    <h1 class="h3 fw-bold mb-3"><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
