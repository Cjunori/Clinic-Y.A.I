<?php

declare(strict_types=1);

namespace common\models;

use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "jadwal_dokter".
 *
 * @property int $id
 * @property int $dokter_id
 * @property int $hari
 * @property string $jam_slot
 * @property int $kuota
 * @property int $aktif
 *
 * @property Dokter $dokter
 * @property Reservasi[] $reservasis
 */
class JadwalDokter extends ActiveRecord
{
    public const HARI_LIST = [
        0 => 'Minggu',
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
    ];

    /**
     * {@inheritdoc}
     */
    public static function tableName(): string
    {
        return '{{%jadwal_dokter}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules(): array
    {
        return [
            [['dokter_id', 'hari', 'jam_slot', 'kuota'], 'required', 'message' => '{attribute} wajib diisi.'],
            [['dokter_id', 'hari', 'kuota', 'aktif'], 'integer'],
            [['hari'], 'integer', 'min' => 0, 'max' => 6],
            [['kuota'], 'integer', 'min' => 1, 'max' => 30],
            [['aktif'], 'default', 'value' => 1],
            [['aktif'], 'in', 'range' => [0, 1]],
            [['jam_slot'], 'string', 'max' => 32],
            [['jam_slot'], 'trim'],
            [['dokter_id'], 'exist', 'skipOnError' => true, 'targetClass' => Dokter::class, 'targetAttribute' => ['dokter_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'dokter_id' => 'Dokter',
            'hari' => 'Hari Praktik',
            'jam_slot' => 'Slot Jam (WIB)',
            'kuota' => 'Kuota Pasien',
            'aktif' => 'Status Aktif',
        ];
    }

    /**
     * Daftar nama hari dalam bahasa Indonesia (0 = Minggu .. 6 = Sabtu).
     *
     * @return array<int, string>
     */
    public static function hariList(): array
    {
        return self::HARI_LIST;
    }

    /**
     * Mengembalikan nama hari praktik berdasarkan kode angka.
     */
    public function getNamaHari(): string
    {
        return self::HARI_LIST[(int) $this->hari] ?? '-';
    }

    /**
     * Menghitung jumlah reservasi aktif pada tanggal tertentu untuk slot ini.
     */
    public function getTerisi(string $tanggal): int
    {
        return (int) Reservasi::find()
            ->where(['jadwal_id' => $this->id, 'tanggal' => $tanggal])
            ->andWhere(['!=', 'status', 'Dibatalkan'])
            ->count();
    }

    /**
     * Menghitung sisa kuota yang tersedia pada tanggal tertentu.
     */
    public function getSisaKuota(string $tanggal): int
    {
        return max(0, (int) $this->kuota - $this->getTerisi($tanggal));
    }

    /**
     * Gets query for [[Dokter]].
     */
    public function getDokter(): ActiveQuery
    {
        return $this->hasOne(Dokter::class, ['id' => 'dokter_id']);
    }

    /**
     * Gets query for [[Reservasis]].
     */
    public function getReservasis(): ActiveQuery
    {
        return $this->hasMany(Reservasi::class, ['jadwal_id' => 'id']);
    }
}
