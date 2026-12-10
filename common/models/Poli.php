<?php

declare(strict_types=1);

namespace common\models;

use yii\db\ActiveRecord;

class Poli extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%poli}}';
    }
}