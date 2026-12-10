<?php

declare(strict_types=1);

$params = array_merge(
    require __DIR__ . '/../../common/config/params.php',
    require __DIR__ . '/../../common/config/params-local.php',
    require __DIR__ . '/params.php',
    require __DIR__ . '/params-local.php'
);

return [
    'id' => 'app-adminKlinik',
    'name' => 'Y.A.I KLINIK',
    'language' => 'id',
    'basePath' => dirname(__DIR__),
    'controllerNamespace' => 'adminKlinik\controllers',
    'bootstrap' => ['log'],
    'modules' => [],
    'components' => [
        'request' => [
            'csrfParam' => '_csrf-adminKlinik',
        ],
        'user' => [
            'identityClass' => \common\adminKlinikModels\User::class,
            'enableAutoLogin' => true,
            'identityCookie' => ['name' => '_identity-adminKlinik', 'httpOnly' => true],
        ],
        'session' => [
            'name' => 'yai-klinik-admin',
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
