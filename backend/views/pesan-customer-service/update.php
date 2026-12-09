<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\PesanCustomerService $model */

$this->title = 'Update Pesan Customer Service: ' . $model->id_pesan;
$this->params['breadcrumbs'][] = ['label' => 'Pesan Customer Services', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_pesan, 'url' => ['view', 'id_pesan' => $model->id_pesan]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="pesan-customer-service-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
