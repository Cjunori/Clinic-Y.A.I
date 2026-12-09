<?php

namespace backend\models;

use Yii;

/**
 * This is the model class for table "poli".
 *
 * @property int $id_poli
 * @property string $nama_poli
 * @property string|null $deskripsi
 * @property int $aktif
 *
 * @property Layanan[] $layanans
 */
class Poli extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'poli';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['deskripsi'], 'default', 'value' => null],
            [['aktif'], 'default', 'value' => 1],
            [['nama_poli'], 'required'],
            [['deskripsi'], 'string'],
            [['aktif'], 'integer'],
            [['nama_poli'], 'string', 'max' => 100],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_poli' => 'Id Poli',
            'nama_poli' => 'Nama Poli',
            'deskripsi' => 'Deskripsi',
            'aktif' => 'Aktif',
        ];
    }

    /**
     * Gets query for [[Layanans]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLayanans()
    {
        return $this->hasMany(Layanan::class, ['id_poli' => 'id_poli']);
    }

}
