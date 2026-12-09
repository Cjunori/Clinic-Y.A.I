<?php

namespace backend\models;

use Yii;

/**
 * This is the model class for table "pesan_customer_service".
 *
 * @property int $id_pesan
 * @property int $id_tiket
 * @property int $id_pengguna
 * @property string $pesan
 * @property string $dibuat_pada
 *
 * @property Pengguna $pengguna
 * @property TiketCustomerService $tiket
 */
class PesanCustomerService extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'pesan_customer_service';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_tiket', 'id_pengguna', 'pesan'], 'required'],
            [['id_tiket', 'id_pengguna'], 'integer'],
            [['pesan'], 'string'],
            [['dibuat_pada'], 'safe'],
            [['id_pengguna'], 'exist', 'skipOnError' => true, 'targetClass' => Pengguna::class, 'targetAttribute' => ['id_pengguna' => 'id_pengguna']],
            [['id_tiket'], 'exist', 'skipOnError' => true, 'targetClass' => TiketCustomerService::class, 'targetAttribute' => ['id_tiket' => 'id_tiket']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_pesan' => 'Id Pesan',
            'id_tiket' => 'Id Tiket',
            'id_pengguna' => 'Id Pengguna',
            'pesan' => 'Pesan',
            'dibuat_pada' => 'Dibuat Pada',
        ];
    }

    /**
     * Gets query for [[Pengguna]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPengguna()
    {
        return $this->hasOne(Pengguna::class, ['id_pengguna' => 'id_pengguna']);
    }

    /**
     * Gets query for [[Tiket]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTiket()
    {
        return $this->hasOne(TiketCustomerService::class, ['id_tiket' => 'id_tiket']);
    }

}
