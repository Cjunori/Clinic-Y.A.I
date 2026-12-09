<?php

namespace backend\models;

use Yii;

/**
 * This is the model class for table "rekam_medis".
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
 * @property Dokter $dokter
 * @property Reservasi $reservasi
 */
class RekamMedis extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'rekam_medis';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['diagnosis', 'tindakan', 'resep'], 'default', 'value' => null],
            [['id_reservasi', 'id_dokter', 'catatan_pemeriksaan'], 'required'],
            [['id_reservasi', 'id_dokter'], 'integer'],
            [['catatan_pemeriksaan', 'diagnosis', 'tindakan', 'resep'], 'string'],
            [['dibuat_pada', 'diubah_pada'], 'safe'],
            [['id_dokter'], 'exist', 'skipOnError' => true, 'targetClass' => Dokter::class, 'targetAttribute' => ['id_dokter' => 'id_dokter']],
            [['id_reservasi'], 'exist', 'skipOnError' => true, 'targetClass' => Reservasi::class, 'targetAttribute' => ['id_reservasi' => 'id_reservasi']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_rekam_medis' => 'Id Rekam Medis',
            'id_reservasi' => 'Id Reservasi',
            'id_dokter' => 'Id Dokter',
            'catatan_pemeriksaan' => 'Catatan Pemeriksaan',
            'diagnosis' => 'Diagnosis',
            'tindakan' => 'Tindakan',
            'resep' => 'Resep',
            'dibuat_pada' => 'Dibuat Pada',
            'diubah_pada' => 'Diubah Pada',
        ];
    }

    /**
     * Gets query for [[Dokter]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDokter()
    {
        return $this->hasOne(Dokter::class, ['id_dokter' => 'id_dokter']);
    }

    /**
     * Gets query for [[Reservasi]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getReservasi()
    {
        return $this->hasOne(Reservasi::class, ['id_reservasi' => 'id_reservasi']);
    }

}
