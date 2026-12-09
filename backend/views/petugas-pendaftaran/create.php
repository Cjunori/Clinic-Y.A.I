<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\PetugasPendaftaran $model */

$this->title = 'Create Petugas Pendaftaran';
$this->params['breadcrumbs'][] = ['label' => 'Petugas Pendaftarans', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="petugas-pendaftaran-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
