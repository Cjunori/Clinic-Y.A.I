<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var backend\models\TiketCustomerService $model */

$this->title = 'Create Tiket Customer Service';
$this->params['breadcrumbs'][] = ['label' => 'Tiket Customer Services', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="tiket-customer-service-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
