<?php

declare(strict_types=1);

use common\models\Reservasi;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var Reservasi[] $data */
/** @var string $tanggal */
/** @var bool $semua */
/** @var string $q */

$this->title = 'Loket Check-In & Manajemen Antrean';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="antrean-index">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <h1 class="h3 fw-bold mb-0"><?= Html::encode($this->title) ?></h1>
        <?= Html::a('Kembali ke Beranda', ['/site/index'], ['class' => 'btn btn-outline-secondary btn-sm']) ?>
    </div>

    <?= $this->render('_loket', [
        'data' => $data,
        'tanggal' => $tanggal,
        'semua' => $semua,
        'q' => $q,
        'filterRoute' => ['index2'],
    ]) ?>
</div>
