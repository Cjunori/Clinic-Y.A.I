<?php

declare(strict_types=1);

namespace common\adminKlinikModels;

use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/** ActiveRecord untuk jadwal dokter sesuai skema MySQL klinik. */
class JadwalDokter extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%jadwal_dokter}}';
    }

    public function rules(): array
    {
        return [
            [['id_dokter', 'id_layanan', 'tanggal', 'jam_mulai', 'jam_selesai', 'kuota'], 'required'],
            [['id_dokter', 'id_layanan', 'kuota', 'aktif'], 'integer'],
            ['kuota', 'integer', 'min' => 1, 'max' => 999],
            ['tanggal', 'date', 'format' => 'php:Y-m-d'],
            [['jam_mulai', 'jam_selesai'], 'match', 'pattern' => '/^([01]\d|2[0-3]):[0-5]\d(:[0-5]\d)?$/'],
            ['jam_selesai', 'validateJamSelesai'],
            ['aktif', 'default', 'value' => 1],
            ['aktif', 'in', 'range' => [0, 1]],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id_dokter' => 'Dokter',
            'id_layanan' => 'Poli / layanan',
            'tanggal' => 'Tanggal praktik',
            'jam_mulai' => 'Jam mulai',
            'jam_selesai' => 'Jam selesai',
            'kuota' => 'Kuota pasien',
            'aktif' => 'Status aktif',
        ];
    }

    public function validateJamSelesai(string $attribute): void
    {
        if (!$this->hasErrors('jam_mulai') && !$this->hasErrors($attribute)
            && strtotime((string) $this->jam_selesai) <= strtotime((string) $this->jam_mulai)) {
            $this->addError($attribute, 'Jam selesai harus setelah jam mulai.');
        }
    }

    public function getDokter(): ActiveQuery
    {
        return $this->hasOne(Dokter::class, ['id_dokter' => 'id_dokter']);
    }

    public function getLayanan(): ActiveQuery
    {
        return $this->hasOne(Layanan::class, ['id_layanan' => 'id_layanan']);
    }

    public function getReservasis(): ActiveQuery
    {
        return $this->hasMany(Reservasi::class, ['id_jadwal' => 'id_jadwal']);
    }

    public function getTerisi(): int
    {
        return (int) $this->getReservasis()
            ->andWhere(['not in', 'status', ['batal', 'tidak_hadir']])
            ->count();
    }

    public function getSisaKuota(): int
    {
        return max(0, (int) $this->kuota - $this->getTerisi());
    }
}