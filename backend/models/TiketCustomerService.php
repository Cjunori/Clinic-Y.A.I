<?php

namespace backend\models;

use Yii;

/**
 * This is the model class for table "tiket_customer_service".
 *
 * @property int $id_tiket
 * @property string $kode_tiket
 * @property int $nik
 * @property string $kategori
 * @property string|null $subjek
 * @property string $status
 * @property int|null $ditangani_oleh
 * @property string $dibuat_pada
 * @property string $diubah_pada
 * @property string|null $waktu_selesai
 *
 * @property Pengguna $ditanganiOleh
 * @property Pasien $nik0
 * @property PesanCustomerService[] $pesanCustomerServices
 */
class TiketCustomerService extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const STATUS_BARU = 'baru';
    const STATUS_DIPROSES = 'diproses';
    const STATUS_SELESAI = 'selesai';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tiket_customer_service';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['subjek', 'ditangani_oleh', 'waktu_selesai'], 'default', 'value' => null],
            [['status'], 'default', 'value' => 'baru'],
            [['kode_tiket', 'nik', 'kategori'], 'required'],
            [['nik', 'ditangani_oleh'], 'integer'],
            [['status'], 'string'],
            [['dibuat_pada', 'diubah_pada', 'waktu_selesai'], 'safe'],
            [['kode_tiket'], 'string', 'max' => 32],
            [['kategori'], 'string', 'max' => 80],
            [['subjek'], 'string', 'max' => 180],
            ['status', 'in', 'range' => array_keys(self::optsStatus())],
            [['nik'], 'exist', 'skipOnError' => true, 'targetClass' => Pasien::class, 'targetAttribute' => ['nik' => 'nik']],
            [['ditangani_oleh'], 'exist', 'skipOnError' => true, 'targetClass' => Pengguna::class, 'targetAttribute' => ['ditangani_oleh' => 'id_pengguna']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_tiket' => 'Id Tiket',
            'kode_tiket' => 'Kode Tiket',
            'nik' => 'Nik',
            'kategori' => 'Kategori',
            'subjek' => 'Subjek',
            'status' => 'Status',
            'ditangani_oleh' => 'Ditangani Oleh',
            'dibuat_pada' => 'Dibuat Pada',
            'diubah_pada' => 'Diubah Pada',
            'waktu_selesai' => 'Waktu Selesai',
        ];
    }

    /**
     * Gets query for [[DitanganiOleh]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDitanganiOleh()
    {
        return $this->hasOne(Pengguna::class, ['id_pengguna' => 'ditangani_oleh']);
    }

    /**
     * Gets query for [[Nik0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getNik0()
    {
        return $this->hasOne(Pasien::class, ['nik' => 'nik']);
    }

    /**
     * Gets query for [[PesanCustomerServices]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPesanCustomerServices()
    {
        return $this->hasMany(PesanCustomerService::class, ['id_tiket' => 'id_tiket']);
    }


    /**
     * column status ENUM value labels
     * @return string[]
     */
    public static function optsStatus()
    {
        return [
            self::STATUS_BARU => 'baru',
            self::STATUS_DIPROSES => 'diproses',
            self::STATUS_SELESAI => 'selesai',
        ];
    }

    /**
     * @return string
     */
    public function displayStatus()
    {
        return self::optsStatus()[$this->status];
    }

    /**
     * @return bool
     */
    public function isStatusBaru()
    {
        return $this->status === self::STATUS_BARU;
    }

    public function setStatusToBaru()
    {
        $this->status = self::STATUS_BARU;
    }

    /**
     * @return bool
     */
    public function isStatusDiproses()
    {
        return $this->status === self::STATUS_DIPROSES;
    }

    public function setStatusToDiproses()
    {
        $this->status = self::STATUS_DIPROSES;
    }

    /**
     * @return bool
     */
    public function isStatusSelesai()
    {
        return $this->status === self::STATUS_SELESAI;
    }

    public function setStatusToSelesai()
    {
        $this->status = self::STATUS_SELESAI;
    }
}
