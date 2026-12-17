<?php

declare(strict_types=1);

Yii::setAlias('@common', dirname(__DIR__));
Yii::setAlias('@adminfrontend', dirname(dirname(__DIR__)) . '/adminfrontend');
Yii::setAlias('@adminKlinik', dirname(dirname(__DIR__)) . '/adminKlinik');
Yii::setAlias('@pasienBackend', dirname(dirname(__DIR__)) . '/pasienBackend');
Yii::setAlias('@dokterBackend', dirname(dirname(__DIR__)) . '/dokterBackend');
Yii::setAlias('@petugasBackend', dirname(dirname(__DIR__)) . '/petugasBackend');
Yii::setAlias('@console', dirname(dirname(__DIR__)) . '/console');