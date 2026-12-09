<?php

declare(strict_types=1);

namespace common\models;

use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "reservasi".
 *
 * @property int $id
 * @property string $kode_booking
 * @property int $pasien_id
 * @property int $dokter_id
 * @property int $jadwal_id
 * @property string $layanan
 * @property string $tanggal
 * @property string $jam_slot
 * @property string $keluhan
 * @property string $status
 * @property string $sumber
 * @property string $created_at
 *
 * @property Pengguna $pasien
 * @property Dokter $dokter
 * @property JadwalDokter $jadwal
 */
class Reservasi extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName(): string
    {
        return '{{%reservasi}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules(): array
    {
        return [
            [['kode_booking', 'pasien_id', 'dokter_id', 'jadwal_id', 'layanan', 'tanggal', 'jam_slot', 'keluhan'], 'required'],
            [['pasien_id', 'dokter_id', 'jadwal_id'], 'integer'],
            [['tanggal'], 'date', 'format' => 'php:Y-m-d'],
            [['keluhan'], 'string'],
            [['kode_booking', 'jam_slot'], 'string', 'max' => 32],
            [['layanan'], 'string', 'max' => 80],
            [['status'], 'in', 'range' => ['Terjadwal', 'Menunggu', 'Diperiksa', 'Selesai', 'Dibatalkan']],
            [['sumber'], 'in', 'range' => ['Online', 'Walk-In']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'kode_booking' => 'Kode Booking',
            'pasien_id' => 'Pasien',
            'dokter_id' => 'Dokter',
            'jadwal_id' => 'Jadwal',
            'layanan' => 'Layanan',
            'tanggal' => 'Tanggal',
            'jam_slot' => 'Jam Slot',
            'keluhan' => 'Keluhan',
            'status' => 'Status',
            'sumber' => 'Sumber',
            'created_at' => 'Dibuat Pada',
        ];
    }

    /**
     * Gets query for [[Pasien]].
     */
    public function getPasien(): ActiveQuery
    {
        return $this->hasOne(Pengguna::class, ['id' => 'pasien_id']);
    }

    /**
     * Gets query for [[Dokter]].
     */
    public function getDokter(): ActiveQuery
    {
        return $this->hasOne(Dokter::class, ['id' => 'dokter_id']);
    }

    /**
     * Gets query for [[Jadwal]].
     */
    public function getJadwal(): ActiveQuery
    {
        return $this->hasOne(JadwalDokter::class, ['id' => 'jadwal_id']);
    }
}
