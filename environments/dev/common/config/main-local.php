<?php

return [
    'components' => [
        'db' => [
            'class' => \yii\db\Connection::class,
            'dsn' => 'mysql:host=localhost;dbname=yai_klinik',
            'username' => 'root',
            'password' => '',
            'charset' => 'utf8',
        ],
    ],
];
