<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\AdminKlinik $model */

$this->title = 'Create Admin Klinik';
$this->params['breadcrumbs'][] = ['label' => 'Admin Kliniks', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="admin-klinik-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
