<?php

declare(strict_types=1);
$dbHost = getenv('MYSQLHOST') ?: 'localhost';
$dbPort = getenv('MYSQLPORT') ?: '3306';
$dbName = getenv('MYSQLDATABASE') ?: 'yai_klinik';
return [
    'container' => [
        'singletons' => [
            \yii\mail\MailerInterface::class => [
                'class' => \yii\symfonymailer\Mailer::class,
                'viewPath' => '@common/mail',
                'useFileTransport' => true,
            ],
        ],
    ],
    'components' => [
        'db' => [
            'class' => \yii\db\Connection::class,
            'dsn' => getenv('YII_DB_DSN') ?: "mysql:host={$dbHost};port={$dbPort};dbname={$dbName}",
            'username' => getenv('YII_DB_USERNAME') ?: (getenv('MYSQLUSER') ?: 'root'),
            'password' => getenv('YII_DB_PASSWORD') ?: (getenv('MYSQLPASSWORD') ?: ''),
            'charset' => 'utf8mb4',
        ],
        'mailer' => \yii\mail\MailerInterface::class,
    ],
];
    