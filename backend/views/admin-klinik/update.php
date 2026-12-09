<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\AdminKlinik $model */

$this->title = 'Update Admin Klinik: ' . $model->id_admin;
$this->params['breadcrumbs'][] = ['label' => 'Admin Kliniks', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_admin, 'url' => ['view', 'id_admin' => $model->id_admin]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="admin-klinik-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
