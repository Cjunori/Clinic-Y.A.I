<?php

declare(strict_types=1);

namespace common\models;

use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * Model untuk tabel `dokter` pada database `yai_klinik`.
 *
 * @property int $id_dokter
 * @property string|null $no_str
 * @property string|null $spesialisasi
 * @property int|null $id_user
 *
 * @property User|null $user
 * @property JadwalDokter[] $jadwalDokters
 */
class Dokter extends ActiveRecord
{
    public string $username = '';

    /**
     * {@inheritdoc}
     */
    public static function tableName(): string
    {
        return '{{%dokter}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules(): array
    {
        return [
            [['id_dokter', 'username'], 'required', 'message' => '{attribute} wajib diisi.'],
            [['id_dokter', 'id_user'], 'integer'],
            [['id_dokter'], 'unique', 'message' => 'ID Dokter sudah digunakan.'],
            [['username'], 'string', 'max' => 255],
            [['no_str'], 'string', 'max' => 20],
            [['spesialisasi'], 'string', 'max' => 16],
            [['username', 'no_str', 'spesialisasi'], 'trim'],
            [['no_str', 'spesialisasi'], 'default', 'value' => null],
            [['id_user'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['id_user' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
    {
        return [
            'id_dokter' => 'ID Dokter',
            'username' => 'Nama Dokter',
            'no_str' => 'No. STR',
            'spesialisasi' => 'Spesialisasi',
            'id_user' => 'Akun User Dokter',
        ];
    }

    /**
     * Gets query for [[User]].
     */
    public function getUser(): ActiveQuery
    {
        return $this->hasOne(User::class, ['id' => 'id_user']);
    }

    /**
     * Gets query for [[JadwalDokters]].
     */
    public function getJadwalDokters(): ActiveQuery
    {
        return $this->hasMany(JadwalDokter::class, ['id_dokter' => 'id_dokter']);
    }

    /**
     * Label lengkap dokter untuk dropdown.
     */
    public function getLabelLengkap(): string
    {
        return ($this->user->username ?? 'Dokter #' . $this->id_dokter)
            . ' — ' . ($this->spesialisasi ?? 'Dokter');
    }
}
