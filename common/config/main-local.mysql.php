<?php

declare(strict_types=1);

/**
 * Konfigurasi database MySQL (XAMPP) untuk Y.A.I KLINIK.
 * Salin file ini menjadi main-local.php jika ingin menggunakan MySQL.
 */
return [
    'components' => [
        'db' => [
            'class' => \yii\db\Connection::class,
            'dsn' => 'mysql:host=localhost;dbname=clinic_yai',
            'username' => 'root',
            'password' => '',
            'charset' => 'utf8mb4',
        ],
    ],
];
