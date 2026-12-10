<?php

declare(strict_types=1);

namespace common\adminKlinikModels;

use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "reservasi".
 *
 * @property int $id
 * @property string $kode_booking
 * @property int $pasien_id
 * @property int $id_dokter
 * @property int $jadwal_id
 * @property string $layanan
 * @property string $tanggal
 * @property string $jam_slot
 * @property string $keluhan
 * @property string $status
 * @property string $sumber
 * @property string $created_at
 *
 * @property User $pasien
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
            [['kode_booking', 'pasien_id', 'id_dokter', 'jadwal_id', 'layanan', 'tanggal', 'jam_slot', 'keluhan'], 'required'],
            [['pasien_id', 'id_dokter', 'jadwal_id'], 'integer'],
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
            'id_dokter' => 'Dokter',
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
        return $this->hasOne(User::class, ['id' => 'pasien_id']);
    }

    /**
     * Gets query for [[Dokter]].
     */
    public function getDokter(): ActiveQuery
    {
        return $this->hasOne(Dokter::class, ['id' => 'id_dokter']);
    }

    /**
     * Gets query for [[Jadwal]].
     */
    public function getJadwal(): ActiveQuery
    {
        return $this->hasOne(JadwalDokter::class, ['id' => 'jadwal_id']);
    }
}
