<?php

declare(strict_types=1);

namespace common\models;

use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * ActiveRecord untuk tabel `rekam_medis`.
 *
 * @property int $id_rekam_medis
 * @property int $id_reservasi
 * @property int $id_dokter
 * @property string $catatan_pemeriksaan
 * @property string|null $diagnosis
 * @property string|null $tindakan
 * @property string|null $resep
 * @property string $dibuat_pada
 * @property string $diubah_pada
 *
 * @property Reservasi $reservasi
 * @property Dokter $dokter
 */
class RekamMedis extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName(): string
    {
        return '{{%rekam_medis}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules(): array
    {
        return [
            [['id_reservasi', 'id_dokter', 'catatan_pemeriksaan'], 'required'],
            [['id_reservasi', 'id_dokter'], 'integer'],
            [['catatan_pemeriksaan', 'diagnosis', 'tindakan', 'resep'], 'string'],
            [
                ['id_reservasi'],
                'exist',
                'skipOnError' => true,
                'targetClass' => Reservasi::class,
                'targetAttribute' => ['id_reservasi' => 'id_reservasi'],
            ],
            [
                ['id_dokter'],
                'exist',
                'skipOnError' => true,
                'targetClass' => Dokter::class,
                'targetAttribute' => ['id_dokter' => 'id_dokter'],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
    {
        return [
            'id_rekam_medis' => 'ID Rekam Medis',
            'id_reservasi' => 'Reservasi',
            'id_dokter' => 'Dokter',
            'catatan_pemeriksaan' => 'Catatan Pemeriksaan',
            'diagnosis' => 'Diagnosis',
            'tindakan' => 'Tindakan',
            'resep' => 'Resep',
            'dibuat_pada' => 'Tanggal Periksa',
            'diubah_pada' => 'Diubah Pada',
        ];
    }

    public function getReservasi(): ActiveQuery
    {
        return $this->hasOne(Reservasi::class, ['id_reservasi' => 'id_reservasi']);
    }

    public function getDokter(): ActiveQuery
    {
        return $this->hasOne(Dokter::class, ['id_dokter' => 'id_dokter']);
    }
}
