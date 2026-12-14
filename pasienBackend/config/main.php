<?php

declare(strict_types=1);

$params = array_merge(
    require __DIR__ . '/../../common/config/params.php',
    require __DIR__ . '/../../common/config/params-local.php',
    require __DIR__ . '/params.php',
);

return [
    'id' => 'app-pasien',
    'name' => 'Y.A.I KLINIK',
    'language' => 'id',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'controllerNamespace' => 'pasien\controllers',
    'components' => [
        'request' => [
        'cookieValidationKey' => '$2y$13$U2aQCahTJrj9pIMDMg',     
        'csrfParam' => '_csrf-pasien',
        ],
        'user' => [
            'identityClass' => \common\models\User::class,
            'enableAutoLogin' => true,
            'identityCookie' => ['name' => '_identity-pasien', 'httpOnly' => true],
        ],
        'session' => [
            'name' => 'yai-klinik-pasien',
        ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => \yii\log\FileTarget::class,
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
    ],
    'params' => $params,
];
