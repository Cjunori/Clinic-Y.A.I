<?php

declare(strict_types=1);

namespace common\adminKlinikModels;

use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/** Profil pasien dengan kunci NIK. */
class Pasien extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%pasien}}';
    }

    public function getUser(): ActiveQuery
    {
        return $this->hasOne(User::class, ['id' => 'id_user']);
    }
}