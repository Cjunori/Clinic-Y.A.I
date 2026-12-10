<?php

declare(strict_types=1);

namespace common\adminKlinikModels;

use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/** Pesan percakapan dalam tiket customer service. */
class PesanCustomerService extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%pesan_customer_service}}';
    }

    public function rules(): array
    {
        return [
            [['id_tiket', 'id_pengguna', 'pesan'], 'required'],
            [['id_tiket', 'id_pengguna'], 'integer'],
            ['pesan', 'string'],
        ];
    }

    public function attributeLabels(): array
    {
        return ['pesan' => 'Pesan'];
    }

    public function getUser(): ActiveQuery
    {
        return $this->hasOne(User::class, ['id' => 'id_pengguna']);
    }
}