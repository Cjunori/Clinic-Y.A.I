<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "dokter".
 *
 * @property int $id_dokter
 * @property string|null $no_str
 * @property string|null $spesialisasi
 * @property int|null $id_user
 *
 * @property JadwalDokter[] $jadwalDokters
 * @property RekamMedis[] $rekamMedis
 * @property User $user
 */
class Dokter extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'dokter';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['no_str', 'spesialisasi', 'id_user'], 'default', 'value' => null],
            [['id_user'], 'integer'],
            [['no_str'], 'string', 'max' => 20],
            [['spesialisasi'], 'string', 'max' => 16],
            [['id_user'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['id_user' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_dokter' => 'Id Dokter',
            'no_str' => 'No Str',
            'spesialisasi' => 'Spesialisasi',
            'id_user' => 'Id User',
        ];
    }

    /**
     * Gets query for [[JadwalDokters]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getJadwalDokters()
    {
        return $this->hasMany(JadwalDokter::class, ['id_dokter' => 'id_dokter']);
    }

    /**
     * Gets query for [[RekamMedis]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRekamMedis()
    {
        return $this->hasMany(RekamMedis::class, ['id_dokter' => 'id_dokter']);
    }

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'id_user']);
    }

}
