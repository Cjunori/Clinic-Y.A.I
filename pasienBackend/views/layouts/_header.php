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
        'label' => 'Beranda',
        'url' => ['/site/index'],
        'active' => $controllerId === 'site' && $actionId === 'index',
    ],
    [
        'label' => 'Layanan',
        'active' => $controllerId === 'layanan',
        'items' => [
            [
                'label' => 'Vaksin',
                'url' => ['/layanan/vaksin'],
                'active' => $controllerId === 'layanan' && $actionId === 'vaksin',
            ],
            [
                'label' => 'Medical Check-Up',
                'url' => ['/layanan/medcheck'],
                'active' => $controllerId === 'layanan' && $actionId === 'medcheck',
            ],
            [
                'label' => 'Poli Umum dan Spesialis',
                'url' => ['/layanan/poli'],
                'active' => $controllerId === 'layanan' && $actionId === 'poli',
            ],
        ],
    ],
    [
        'label' => 'Jadwal dan Dokter',
        'url' => ['/jadwal-dokter/index2'],
        'active' => $controllerId === 'jadwal-dokter',
    ],
    [
        'label' => 'Tentang Kami',
        'url' => ['/site/tentang'],
        'active' => $controllerId === 'site' && $actionId === 'tentang',
    ],
    [
        'label' => 'Customer Service',
        'url' => ['/customer-service/index2'],
        'active' => $controllerId === 'customer-service',
    ],
    [
        'label' => 'Portal',
        'active' => $controllerId === 'portal',
        'items' => [
            [
                'label' => 'Antrean dan Reservasi',
                'url' => ['/portal/antrean'],
                'active' => $controllerId === 'portal' && in_array($actionId, ['index', 'antrean', 'view', 'ubah-jadwal', 'profil'], true),
            ],
            [
                'label' => 'Riwayat',
                'url' => ['/portal/riwayat'],
                'active' => $controllerId === 'portal' && $actionId === 'riwayat',
            ],
        ],
    ],
    [
        'label' => 'Masuk / Daftar',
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
        'visible' => !Yii::$app->user->isGuest,
    ],
];
?>
<header id="header">
    <?php NavBar::begin(
        [
            'brandLabel' => Yii::$app->name,
            'brandUrl' => Yii::$app->homeUrl,
            'options' => ['class' => 'navbar-expand-md navbar-dark bg-dark fixed-top'],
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
            'class' => 'btn btn-link nav-link fs-5',
            'aria-label' => 'Switch to dark mode',
        ],
    ) ?>
    <?php NavBar::end() ?>
</header>
