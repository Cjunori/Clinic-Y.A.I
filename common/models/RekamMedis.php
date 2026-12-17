<?php

declare(strict_types=1);

namespace common\models;

use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * ActiveRecord untuk tabel `rekam_medis` pada database `yai_klinik`.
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
            [
                ['id_reservasi', 'id_dokter', 'catatan_pemeriksaan', 'diagnosis', 'tindakan'],
                'required',
                'message' => '{attribute} wajib diisi.',
            ],
            [['id_reservasi', 'id_dokter'], 'integer'],
            [['catatan_pemeriksaan', 'diagnosis', 'tindakan', 'resep'], 'string'],
            [['catatan_pemeriksaan', 'diagnosis', 'tindakan', 'resep'], 'trim'],
            [['resep'], 'default', 'value' => null],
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
            'catatan_pemeriksaan' => 'Catatan Pemeriksaan (Tanda Vital / Catatan)',
            'diagnosis' => 'Diagnosa Medis',
            'tindakan' => 'Tindakan Medis',
            'resep' => 'Resep Obat / Vaksin',
            'dibuat_pada' => 'Tanggal Periksa',
            'diubah_pada' => 'Diubah Pada',
        ];
    }

    /**
     * Relasi ke data reservasi.
     */
    public function getReservasi(): ActiveQuery
    {
        return $this->hasOne(Reservasi::class, ['id_reservasi' => 'id_reservasi']);
    }

    /**
     * Relasi ke profil dokter pemeriksa.
     */
    public function getDokter(): ActiveQuery
    {
        return $this->hasOne(Dokter::class, ['id_dokter' => 'id_dokter']);
    }
}
