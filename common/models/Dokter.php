<?php

declare(strict_types=1);

namespace common\models;

use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

class Dokter extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%dokter}}';
    }

    public function getUser(): ActiveQuery
    {
        return $this->hasOne(User::class, ['id' => 'id_user']);
    }

    public function getJadwalDokters(): ActiveQuery
    {
        return $this->hasMany(JadwalDokter::class, ['id_dokter' => 'id_dokter']);
    }

    public function getLabelLengkap(): string
    {
        return ($this->user->username ?? 'Dokter #' . $this->id_dokter)
            . ' — ' . ($this->spesialisasi ?? 'Dokter');
    }
}
