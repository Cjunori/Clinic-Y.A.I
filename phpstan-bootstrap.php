<?php

declare(strict_types=1);

defined('YII_DEBUG') or define('YII_DEBUG', true);
defined('YII_ENV') or define('YII_ENV', 'test');

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/vendor/yiisoft/yii2/Yii.php';

Yii::setAlias('@common', __DIR__ . '/common');
Yii::setAlias('@frontend', __DIR__ . '/frontend');
Yii::setAlias('@petugasBackend', __DIR__ . '/petugasBackend');

Yii::setAlias('@pasien', __DIR__ . '/pasien');
Yii::setAlias('@adminKlinik', __DIR__ . '/adminKlinik');
Yii::setAlias('@console', __DIR__ . '/console');
