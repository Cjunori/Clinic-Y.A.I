<?php

declare(strict_types=1);

namespace common\models;

use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "dokter".
 *
 * @property int $id
 * @property int $pengguna_id
 * @property string $spesialisasi
 * @property string $poli
 * @property string $layanan_utama
 * @property string $no_str
 * @property int $pengalaman_tahun
 * @property string $bio
 *
 * @property Pengguna $pengguna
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
            [['pengguna_id', 'spesialisasi', 'poli', 'layanan_utama', 'no_str'], 'required'],
            [['pengguna_id', 'pengalaman_tahun'], 'integer'],
            [['bio'], 'string'],
            [['spesialisasi', 'poli'], 'string', 'max' => 120],
            [['layanan_utama'], 'string', 'max' => 80],
            [['no_str'], 'string', 'max' => 64],
            [['pengguna_id'], 'unique'],
            [['pengguna_id'], 'exist', 'skipOnError' => true, 'targetClass' => Pengguna::class, 'targetAttribute' => ['pengguna_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'pengguna_id' => 'Akun Pengguna',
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
        $nama = $this->pengguna->nama ?? 'Dokter #' . $this->id;
        return $nama . ' — ' . $this->poli;
    }

    /**
     * Gets query for [[Pengguna]].
     */
    public function getPengguna(): ActiveQuery
    {
        return $this->hasOne(Pengguna::class, ['id' => 'pengguna_id']);
    }

    /**
     * Gets query for [[JadwalDokters]].
     */
    public function getJadwalDokters(): ActiveQuery
    {
        return $this->hasMany(JadwalDokter::class, ['dokter_id' => 'id']);
    }
}
