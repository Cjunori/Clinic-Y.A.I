<?php

declare(strict_types=1);

namespace common\adminKlinikModels;

use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

class Layanan extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%layanan}}';
    }

    public function getPoli(): ActiveQuery
    {
        return $this->hasOne(Poli::class, ['id_poli' => 'id_poli']);
    }
}
