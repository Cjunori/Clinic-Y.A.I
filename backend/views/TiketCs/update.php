<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var backend\models\TiketCustomerService $model */

$this->title = 'Update Tiket Customer Service: ' . $model->id_tiket;
$this->params['breadcrumbs'][] = ['label' => 'Tiket Customer Services', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_tiket, 'url' => ['view', 'id_tiket' => $model->id_tiket]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="tiket-customer-service-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
