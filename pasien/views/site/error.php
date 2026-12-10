<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var string $name */
/** @var string $message */
/** @var Exception $exception */

use yii\helpers\Html;

$this->title = $name;
?>
<div class="site-error d-flex justify-content-center align-items-center py-5">
    <div class="site-error-content">
        <h1><?= Html::encode($this->title) ?></h1>

        <div class="alert alert-danger">
            <?= nl2br(Html::encode($message)) ?>
        </div>

        <p>
            Terjadi kesalahan saat memproses permintaan Anda.
        </p>
        <p>
            <?= Html::a('Kembali ke Beranda', ['/site/index'], ['class' => 'btn btn-primary btn-sm']) ?>
        </p>
    </div>
</div>
