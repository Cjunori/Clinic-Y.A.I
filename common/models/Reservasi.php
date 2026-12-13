<?php

declare(strict_types=1);

namespace common\models;

use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * ActiveRecord untuk tabel `reservasi` pada database `yai_klinik`.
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
 * @property Pasien $pasien
 * @property JadwalDokter $jadwal
 * @property User|null $dibuatOleh
 * @property RekamMedis[] $rekamMedis
 * @property RekamMedis|null $rekamMedisUtama
 */
class Reservasi extends ActiveRecord
{
    public const JENIS_ONLINE = 'online';
    public const JENIS_WALK_IN = 'walk_in';

    public const STATUS_TERJADWAL = 'terjadwal';
    public const STATUS_MENUNGGU = 'menunggu';
    public const STATUS_PEMERIKSAAN = 'pemeriksaan';
    public const STATUS_SELESAI = 'selesai';
    public const STATUS_BATAL = 'batal';
    public const STATUS_TIDAK_HADIR = 'tidak_hadir';

    /**
     * {@inheritdoc}
     */
    public static function tableName(): string
    {
        return '{{%reservasi}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules(): array
    {
        return [
            [['kode_antrian', 'nomor_antrian', 'nik', 'id_jadwal'], 'required', 'message' => '{attribute} wajib diisi.'],
            [['nomor_antrian', 'nik', 'id_jadwal', 'dibuat_oleh'], 'integer'],
            [['keluhan'], 'string'],
            [['kode_antrian'], 'string', 'max' => 32],
            [['waktu_check_in', 'waktu_dipanggil', 'waktu_selesai'], 'safe'],
            [['jenis_pendaftaran'], 'default', 'value' => self::JENIS_ONLINE],
            [['jenis_pendaftaran'], 'in', 'range' => array_keys(self::optsJenisPendaftaran())],
            [['status'], 'default', 'value' => self::STATUS_TERJADWAL],
            [['status'], 'in', 'range' => array_keys(self::optsStatus())],
            [
                ['nik'],
                'exist',
                'skipOnError' => true,
                'targetClass' => Pasien::class,
                'targetAttribute' => ['nik' => 'nik'],
            ],
            [
                ['id_jadwal'],
                'exist',
                'skipOnError' => true,
                'targetClass' => JadwalDokter::class,
                'targetAttribute' => ['id_jadwal' => 'id_jadwal'],
            ],
            [
                ['dibuat_oleh'],
                'exist',
                'skipOnError' => true,
                'targetClass' => User::class,
                'targetAttribute' => ['dibuat_oleh' => 'id'],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
    {
        return [
            'id_reservasi' => 'ID Reservasi',
            'kode_antrian' => 'Kode Antrean',
            'nomor_antrian' => 'No. Antrean',
            'nik' => 'NIK Pasien',
            'id_jadwal' => 'Jadwal Praktik',
            'keluhan' => 'Keluhan',
            'jenis_pendaftaran' => 'Sumber',
            'status' => 'Status',
            'waktu_check_in' => 'Waktu Check-In',
            'waktu_dipanggil' => 'Waktu Dipanggil',
            'waktu_selesai' => 'Waktu Selesai',
            'dibuat_oleh' => 'Dibuat Oleh',
            'dibuat_pada' => 'Dibuat Pada',
            'diubah_pada' => 'Diubah Pada',
        ];
    }

    /**
     * Daftar label status antrean.
     *
     * @return array<string, string>
     */
    public static function optsStatus(): array
    {
        return [
            self::STATUS_TERJADWAL => 'Terjadwal',
            self::STATUS_MENUNGGU => 'Menunggu',
            self::STATUS_PEMERIKSAAN => 'Diperiksa',
            self::STATUS_SELESAI => 'Selesai',
            self::STATUS_BATAL => 'Dibatalkan',
            self::STATUS_TIDAK_HADIR => 'Tidak Hadir',
        ];
    }

    /**
     * Daftar label sumber pendaftaran.
     *
     * @return array<string, string>
     */
    public static function optsJenisPendaftaran(): array
    {
        return [
            self::JENIS_ONLINE => 'Online',
            self::JENIS_WALK_IN => 'Walk-In',
        ];
    }

    /**
     * Relasi ke data pasien.
     */
    public function getPasien(): ActiveQuery
    {
        return $this->hasOne(Pasien::class, ['nik' => 'nik']);
    }

    /**
     * Relasi ke jadwal praktik dokter.
     */
    public function getJadwal(): ActiveQuery
    {
        return $this->hasOne(JadwalDokter::class, ['id_jadwal' => 'id_jadwal']);
    }

    /**
     * Relasi ke akun pembuat reservasi.
     */
    public function getDibuatOleh(): ActiveQuery
    {
        return $this->hasOne(User::class, ['id' => 'dibuat_oleh']);
    }

    /**
     * Relasi ke seluruh catatan rekam medis reservasi.
     */
    public function getRekamMedis(): ActiveQuery
    {
        return $this->hasMany(RekamMedis::class, ['id_reservasi' => 'id_reservasi']);
    }

    /**
     * Relasi ke hasil rekam medis utama reservasi ini.
     */
    public function getRekamMedisUtama(): ActiveQuery
    {
        return $this->hasOne(RekamMedis::class, ['id_reservasi' => 'id_reservasi']);
    }

    /**
     * Label status berbahasa Indonesia sesuai y.a.i-klinik.
     */
    public function getStatusLabel(): string
    {
        return self::optsStatus()[$this->status] ?? $this->status;
    }

    /**
     * Label sumber pendaftaran.
     */
    public function getJenisLabel(): string
    {
        return self::optsJenisPendaftaran()[$this->jenis_pendaftaran] ?? $this->jenis_pendaftaran;
    }

    /**
     * Kelas badge Bootstrap 5 untuk status antrean.
     */
    public function getBadgeClass(): string
    {
        return match ($this->status) {
            self::STATUS_MENUNGGU => 'bg-primary-subtle text-primary border border-primary-subtle',
            self::STATUS_PEMERIKSAAN => 'bg-info-subtle text-info border border-info-subtle',
            self::STATUS_SELESAI => 'bg-success-subtle text-success border border-success-subtle',
            self::STATUS_BATAL, self::STATUS_TIDAK_HADIR => 'bg-danger-subtle text-danger border border-danger-subtle',
            default => 'bg-secondary-subtle text-secondary border border-secondary-subtle',
        };
    }

    /**
     * Menormalisasi format tanggal Y-m-d dengan fallback hari ini.
     */
    public static function normalizeTanggal(?string $tanggal): string
    {
        if ($tanggal === null || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
            return date('Y-m-d');
        }

        $date = \DateTimeImmutable::createFromFormat('!Y-m-d', $tanggal);
        return $date !== false && $date->format('Y-m-d') === $tanggal ? $tanggal : date('Y-m-d');
    }
}
