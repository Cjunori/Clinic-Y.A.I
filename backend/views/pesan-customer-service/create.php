<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\PesanCustomerService $model */

$this->title = 'Create Pesan Customer Service';
$this->params['breadcrumbs'][] = ['label' => 'Pesan Customer Services', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="pesan-customer-service-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
