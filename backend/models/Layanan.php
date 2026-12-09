<?php

namespace backend\models;

use Yii;

/**
 * This is the model class for table "layanan".
 *
 * @property int $id_layanan
 * @property int $id_poli
 * @property string $nama_layanan
 * @property string|null $deskripsi
 * @property int $aktif
 *
 * @property JadwalDokter[] $jadwalDokters
 * @property Poli $poli
 */
class Layanan extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'layanan';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['deskripsi'], 'default', 'value' => null],
            [['aktif'], 'default', 'value' => 1],
            [['id_poli', 'nama_layanan'], 'required'],
            [['id_poli', 'aktif'], 'integer'],
            [['deskripsi'], 'string'],
            [['nama_layanan'], 'string', 'max' => 100],
            [['id_poli'], 'exist', 'skipOnError' => true, 'targetClass' => Poli::class, 'targetAttribute' => ['id_poli' => 'id_poli']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_layanan' => 'Id Layanan',
            'id_poli' => 'Id Poli',
            'nama_layanan' => 'Nama Layanan',
            'deskripsi' => 'Deskripsi',
            'aktif' => 'Aktif',
        ];
    }

    /**
     * Gets query for [[JadwalDokters]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getJadwalDokters()
    {
        return $this->hasMany(JadwalDokter::class, ['id_layanan' => 'id_layanan']);
    }

    /**
     * Gets query for [[Poli]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPoli()
    {
        return $this->hasOne(Poli::class, ['id_poli' => 'id_poli']);
    }

}
