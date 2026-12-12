<?php

declare(strict_types=1);

/** @var yii\web\View $this */

use yii\helpers\Html;

?>
<footer id="footer" class="mt-auto py-3 bg-body-tertiary border-top">
    <div class="container">
        <div class="row text-body-secondary small">
            <div class="col-md-6 text-center text-md-start">
                &copy; <?= Html::encode(Yii::$app->name) ?> <?= date('Y') ?> — Portal Petugas Pendaftaran
            </div>
            <div class="col-md-6 text-center text-md-end">
                Jl. Salemba Raya No. 7A, Jakarta Pusat · (021) 391-4820
            </div>
        </div>
    </div>
</footer>
