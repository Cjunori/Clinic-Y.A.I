<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "pasien".
 *
 * @property int $nik
 * @property string|null $alamat
 * @property string|null $tgl_lahir
 * @property int|null $no_telp
 * @property int|null $id_user
 *
 * @property Reservasi[] $reservasis
 * @property TiketCustomerService[] $tiketCustomerServices
 * @property User $user
 */
class Pasien extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'pasien';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['alamat', 'tgl_lahir', 'no_telp', 'id_user'], 'default', 'value' => null],
            [['nik'], 'required'],
            [['nik', 'no_telp', 'id_user'], 'integer'],
            [['tgl_lahir'], 'safe'],
            [['alamat'], 'string', 'max' => 32],
            [['nik'], 'unique'],
            [['id_user'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['id_user' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'nik' => 'Nik',
            'alamat' => 'Alamat',
            'tgl_lahir' => 'Tgl Lahir',
            'no_telp' => 'No Telp',
            'id_user' => 'Id User',
        ];
    }

    /**
     * Gets query for [[Reservasis]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getReservasis()
    {
        return $this->hasMany(Reservasi::class, ['nik' => 'nik']);
    }

    /**
     * Gets query for [[TiketCustomerServices]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTiketCustomerServices()
    {
        return $this->hasMany(TiketCustomerService::class, ['nik' => 'nik']);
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
