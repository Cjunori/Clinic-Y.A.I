<?php

declare(strict_types=1);

/** @var yii\web\View $this */

use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;
use yii\helpers\Html;

$controllerId = Yii::$app->controller->id;
$actionId = Yii::$app->controller->action->id;
$isLoggedIn = !Yii::$app->user->isGuest;

$items = [
    [
        'label' => 'Dokter',
        'url' => ['/dokter/index2'],
        'visible' => $isLoggedIn,
        'active' => $controllerId === 'dokter',
    ],    
    [
        'label' => 'Jadwal Dokter',
        'visible' => $isLoggedIn,
        'active' => $controllerId === 'jadwal-dokter',
        'items' => [
            [
                'label' => 'Kelola Jadwal',
                'url' => ['/jadwal-dokter/index2'],
                'active' => $controllerId === 'jadwal-dokter' && in_array($actionId, ['index', 'index2', 'create', 'update', 'view'], true),
            ],
            [
                'label' => 'Lihat Jadwal',
                'url' => ['/jadwal-dokter/lihat'],
                'active' => $controllerId === 'jadwal-dokter' && $actionId === 'lihat',
            ],
        ],
    ],
    [
        'label' => 'Laporan Kunjungan',
        'url' => ['/laporan/index2'],
        'visible' => $isLoggedIn,
        'active' => $controllerId === 'laporan',
    ],
    [
        'label' => 'Tiket Customer Service',
        'url' => ['/tiket-cs/index2'],
        'visible' => $isLoggedIn,
        'active' => $controllerId === 'tiket-cs',
    ],
    [
        'label' => 'Masuk',
        'url' => ['/site/login'],
        'visible' => Yii::$app->user->isGuest,
        'active' => $controllerId === 'site' && in_array($actionId, ['login', 'signup'], true),
    ],
    [
        'label' => 'Logout (' . Html::encode(Yii::$app->user->identity?->username ?? '') . ')',
        'url' => ['/site/logout'],
        'linkOptions' => [
            'data-method' => 'post',
            'class' => 'logout',
        ],
        'visible' => $isLoggedIn,
    ],
 
];
?>
<header id="header">
    <?php NavBar::begin(
        [
            'brandLabel' => Html::img(
                '@web/images/logo-yai-klinik.svg',
                [
                    'alt' => 'Y.A.I KLINIK',
                    'height' => 28,
                    'class' => 'me-2 rounded-1',
                ],
            ) . Html::encode(Yii::$app->name),
            'brandUrl' => Yii::$app->homeUrl,
            'options' => ['class' => 'navbar-expand-md navbar-dark yai-navbar fixed-top'],
        ],
    ) ?>
    <?= Nav::widget(
        [
            'options' => ['class' => 'navbar-nav me-auto'],
            'encodeLabels' => false,
            'items' => $items,
        ],
    ) ?>
    <?= Html::button(
        '&#127769;',
        [
            'id' => 'theme-toggle',
            'class' => 'btn btn-link nav-link fs-5 text-white',
            'aria-label' => 'Switch to dark mode',
        ],
    ) ?>
    <?php NavBar::end() ?>
</header>