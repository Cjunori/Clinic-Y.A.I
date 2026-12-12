<?php

declare(strict_types=1);

namespace common\models;

use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * ActiveRecord untuk tabel `petugas_pendaftaran` pada database `yai_klinik`.
 *
 * @property int $id_petugas
 * @property int $id_user
 *
 * @property User $user
 */
class PetugasPendaftaran extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName(): string
    {
        return '{{%petugas_pendaftaran}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules(): array
    {
        return [
            [['id_user'], 'required', 'message' => '{attribute} wajib diisi.'],
            [['id_user'], 'integer'],
            [
                ['id_user'],
                'exist',
                'skipOnError' => true,
                'targetClass' => User::class,
                'targetAttribute' => ['id_user' => 'id'],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
    {
        return [
            'id_petugas' => 'ID Petugas',
            'id_user' => 'Akun User',
        ];
    }

    /**
     * Relasi ke akun user petugas pendaftaran.
     */
    public function getUser(): ActiveQuery
    {
        return $this->hasOne(User::class, ['id' => 'id_user']);
    }
}
