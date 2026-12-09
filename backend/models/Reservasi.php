<?php

namespace backend\models;

use Yii;

/**
 * This is the model class for table "reservasi".
 *
 * @property int $id_reservasi
 * @property string $kode_antrian
 * @property int $nomor_antrian
 * @property int $nik
 * @property int $id_jadwal
 * @property string|null $keluhan
 * @property string $jenis_pendaftaran
 * @property string $status
 * @property string|null $waktu_check_in
 * @property string|null $waktu_dipanggil
 * @property string|null $waktu_selesai
 * @property int|null $dibuat_oleh
 * @property string $dibuat_pada
 * @property string $diubah_pada
 *
 * @property Pengguna $dibuatOleh
 * @property JadwalDokter $jadwal
 * @property Pasien $nik0
 * @property RekamMedis[] $rekamMedis
 */
class Reservasi extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const JENIS_PENDAFTARAN_ONLINE = 'online';
    const JENIS_PENDAFTARAN_WALK_IN = 'walk_in';
    const STATUS_TERJADWAL = 'terjadwal';
    const STATUS_MENUNGGU = 'menunggu';
    const STATUS_PEMERIKSAAN = 'pemeriksaan';
    const STATUS_SELESAI = 'selesai';
    const STATUS_BATAL = 'batal';
    const STATUS_TIDAK_HADIR = 'tidak_hadir';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'reservasi';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['keluhan', 'waktu_check_in', 'waktu_dipanggil', 'waktu_selesai', 'dibuat_oleh'], 'default', 'value' => null],
            [['jenis_pendaftaran'], 'default', 'value' => 'online'],
            [['status'], 'default', 'value' => 'terjadwal'],
            [['kode_antrian', 'nomor_antrian', 'nik', 'id_jadwal'], 'required'],
            [['nomor_antrian', 'nik', 'id_jadwal', 'dibuat_oleh'], 'integer'],
            [['keluhan', 'jenis_pendaftaran', 'status'], 'string'],
            [['waktu_check_in', 'waktu_dipanggil', 'waktu_selesai', 'dibuat_pada', 'diubah_pada'], 'safe'],
            [['kode_antrian'], 'string', 'max' => 32],
            ['jenis_pendaftaran', 'in', 'range' => array_keys(self::optsJenisPendaftaran())],
            ['status', 'in', 'range' => array_keys(self::optsStatus())],
            [['id_jadwal'], 'exist', 'skipOnError' => true, 'targetClass' => JadwalDokter::class, 'targetAttribute' => ['id_jadwal' => 'id_jadwal']],
            [['nik'], 'exist', 'skipOnError' => true, 'targetClass' => Pasien::class, 'targetAttribute' => ['nik' => 'nik']],
            [['dibuat_oleh'], 'exist', 'skipOnError' => true, 'targetClass' => Pengguna::class, 'targetAttribute' => ['dibuat_oleh' => 'id_pengguna']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_reservasi' => 'Id Reservasi',
            'kode_antrian' => 'Kode Antrian',
            'nomor_antrian' => 'Nomor Antrian',
            'nik' => 'Nik',
            'id_jadwal' => 'Id Jadwal',
            'keluhan' => 'Keluhan',
            'jenis_pendaftaran' => 'Jenis Pendaftaran',
            'status' => 'Status',
            'waktu_check_in' => 'Waktu Check In',
            'waktu_dipanggil' => 'Waktu Dipanggil',
            'waktu_selesai' => 'Waktu Selesai',
            'dibuat_oleh' => 'Dibuat Oleh',
            'dibuat_pada' => 'Dibuat Pada',
            'diubah_pada' => 'Diubah Pada',
        ];
    }

    /**
     * Gets query for [[DibuatOleh]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDibuatOleh()
    {
        return $this->hasOne(Pengguna::class, ['id_pengguna' => 'dibuat_oleh']);
    }

    /**
     * Gets query for [[Jadwal]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getJadwal()
    {
        return $this->hasOne(JadwalDokter::class, ['id_jadwal' => 'id_jadwal']);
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
     * Gets query for [[RekamMedis]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRekamMedis()
    {
        return $this->hasMany(RekamMedis::class, ['id_reservasi' => 'id_reservasi']);
    }


    /**
     * column jenis_pendaftaran ENUM value labels
     * @return string[]
     */
    public static function optsJenisPendaftaran()
    {
        return [
            self::JENIS_PENDAFTARAN_ONLINE => 'online',
            self::JENIS_PENDAFTARAN_WALK_IN => 'walk_in',
        ];
    }

    /**
     * column status ENUM value labels
     * @return string[]
     */
    public static function optsStatus()
    {
        return [
            self::STATUS_TERJADWAL => 'terjadwal',
            self::STATUS_MENUNGGU => 'menunggu',
            self::STATUS_PEMERIKSAAN => 'pemeriksaan',
            self::STATUS_SELESAI => 'selesai',
            self::STATUS_BATAL => 'batal',
            self::STATUS_TIDAK_HADIR => 'tidak_hadir',
        ];
    }

    /**
     * @return string
     */
    public function displayJenisPendaftaran()
    {
        return self::optsJenisPendaftaran()[$this->jenis_pendaftaran];
    }

    /**
     * @return bool
     */
    public function isJenisPendaftaranOnline()
    {
        return $this->jenis_pendaftaran === self::JENIS_PENDAFTARAN_ONLINE;
    }

    public function setJenisPendaftaranToOnline()
    {
        $this->jenis_pendaftaran = self::JENIS_PENDAFTARAN_ONLINE;
    }

    /**
     * @return bool
     */
    public function isJenisPendaftaranWalkin()
    {
        return $this->jenis_pendaftaran === self::JENIS_PENDAFTARAN_WALK_IN;
    }

    public function setJenisPendaftaranToWalkin()
    {
        $this->jenis_pendaftaran = self::JENIS_PENDAFTARAN_WALK_IN;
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
    public function isStatusTerjadwal()
    {
        return $this->status === self::STATUS_TERJADWAL;
    }

    public function setStatusToTerjadwal()
    {
        $this->status = self::STATUS_TERJADWAL;
    }

    /**
     * @return bool
     */
    public function isStatusMenunggu()
    {
        return $this->status === self::STATUS_MENUNGGU;
    }

    public function setStatusToMenunggu()
    {
        $this->status = self::STATUS_MENUNGGU;
    }

    /**
     * @return bool
     */
    public function isStatusPemeriksaan()
    {
        return $this->status === self::STATUS_PEMERIKSAAN;
    }

    public function setStatusToPemeriksaan()
    {
        $this->status = self::STATUS_PEMERIKSAAN;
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

    /**
     * @return bool
     */
    public function isStatusBatal()
    {
        return $this->status === self::STATUS_BATAL;
    }

    public function setStatusToBatal()
    {
        $this->status = self::STATUS_BATAL;
    }

    /**
     * @return bool
     */
    public function isStatusTidakhadir()
    {
        return $this->status === self::STATUS_TIDAK_HADIR;
    }

    public function setStatusToTidakhadir()
    {
        $this->status = self::STATUS_TIDAK_HADIR;
    }
}
