<?php

declare(strict_types=1);

namespace common\models;

use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "dokter".
 *
 * @property int $id
 * @property int $user_id
 * @property string $spesialisasi
 * @property string $poli
 * @property string $layanan_utama
 * @property string $no_str
 * @property int $pengalaman_tahun
 * @property string $bio
 *
 * @property User $user
 * @property JadwalDokter[] $jadwalDokters
 */
class Dokter extends ActiveRecord
{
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
            [['user_id', 'spesialisasi', 'poli', 'layanan_utama', 'no_str'], 'required'],
            [['user_id', 'pengalaman_tahun'], 'integer'],
            [['bio'], 'string'],
            [['spesialisasi', 'poli'], 'string', 'max' => 120],
            [['layanan_utama'], 'string', 'max' => 80],
            [['no_str'], 'string', 'max' => 64],
            [['user_id'], 'unique'],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'user_id' => 'Akun User',
            'spesialisasi' => 'Spesialisasi',
            'poli' => 'Poli',
            'layanan_utama' => 'Layanan Utama',
            'no_str' => 'No. STR',
            'pengalaman_tahun' => 'Pengalaman (Tahun)',
            'bio' => 'Biografi',
        ];
    }

    /**
     * Nama lengkap dokter beserta poli untuk dropdown form.
     */
    public function getLabelLengkap(): string
    {
        $nama = $this->user->nama ?? 'Dokter #' . $this->id;
        return $nama . ' — ' . $this->poli;
    }

    /**
     * Gets query for [[User]].
     */
    public function getUser(): ActiveQuery
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    /**
     * Gets query for [[JadwalDokters]].
     */
    public function getJadwalDokters(): ActiveQuery
    {
        return $this->hasMany(JadwalDokter::class, ['dokter_id' => 'id']);
    }
}
