<?php

namespace common\models;

use Yii;
use backend\models\Dokter;
use backend\models\Layanan;
use backend\models\Reservasi;

/**
 * This is the model class for table "jadwal_dokter".
 *
 * @property int $id_jadwal
 * @property int $id_dokter
 * @property int $id_layanan
 * @property string $tanggal
 * @property string $jam_mulai
 * @property string $jam_selesai
 * @property int $kuota
 * @property int $aktif
 * @property string $dibuat_pada
 *
 * @property Dokter $dokter
 * @property Layanan $layanan
 * @property Reservasi[] $reservasis
 */
class JadwalDokter extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'jadwal_dokter';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['aktif'], 'default', 'value' => 1],
            [['id_dokter', 'id_layanan', 'tanggal', 'jam_mulai', 'jam_selesai', 'kuota'], 'required'],
            [['id_dokter', 'id_layanan', 'kuota', 'aktif'], 'integer'],
            [['tanggal', 'jam_mulai', 'jam_selesai', 'dibuat_pada'], 'safe'],
            [['id_dokter'], 'exist', 'skipOnError' => true, 'targetClass' => Dokter::class, 'targetAttribute' => ['id_dokter' => 'id_dokter']],
            [['id_layanan'], 'exist', 'skipOnError' => true, 'targetClass' => Layanan::class, 'targetAttribute' => ['id_layanan' => 'id_layanan']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_jadwal' => 'Id Jadwal',
            'id_dokter' => 'Id Dokter',
            'id_layanan' => 'Id Layanan',
            'tanggal' => 'Tanggal',
            'jam_mulai' => 'Jam Mulai',
            'jam_selesai' => 'Jam Selesai',
            'kuota' => 'Kuota',
            'aktif' => 'Aktif',
            'dibuat_pada' => 'Dibuat Pada',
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
     * Gets query for [[Layanan]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLayanan()
    {
        return $this->hasOne(Layanan::class, ['id_layanan' => 'id_layanan']);
    }

    /**
     * Gets query for [[Reservasis]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getReservasis()
    {
        return $this->hasMany(Reservasi::class, ['id_jadwal' => 'id_jadwal']);
    }

}
