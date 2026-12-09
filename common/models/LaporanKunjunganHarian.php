<?php

namespace backend\models;

use Yii;

/**
 * This is the model class for table "laporan_kunjungan_harian".
 *
 * @property string $tanggal
 * @property string $nama_poli
 * @property string|null $nama_dokter
 * @property int $total_reservasi
 * @property float|null $total_selesai
 */
class LaporanKunjunganHarian extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'laporan_kunjungan_harian';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nama_dokter', 'total_selesai'], 'default', 'value' => null],
            [['total_reservasi'], 'default', 'value' => 0],
            [['tanggal', 'nama_poli'], 'required'],
            [['tanggal'], 'safe'],
            [['total_reservasi'], 'integer'],
            [['total_selesai'], 'number'],
            [['nama_poli'], 'string', 'max' => 100],
            [['nama_dokter'], 'string', 'max' => 64],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'tanggal' => 'Tanggal',
            'nama_poli' => 'Nama Poli',
            'nama_dokter' => 'Nama Dokter',
            'total_reservasi' => 'Total Reservasi',
            'total_selesai' => 'Total Selesai',
        ];
    }

}
