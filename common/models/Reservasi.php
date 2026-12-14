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
 * @property User|null $dibuatOleh
 * @property JadwalDokter $jadwal
 * @property Pasien $PasienBackend
 * @property Pasien $nik0
 * @property RekamMedis[] $rekamMedis
 */
class Reservasi extends ActiveRecord
{
    public const JENIS_PENDAFTARAN_ONLINE = 'online';
    public const JENIS_PENDAFTARAN_WALK_IN = 'walk_in';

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
            [['keluhan', 'waktu_check_in', 'waktu_dipanggil', 'waktu_selesai', 'dibuat_oleh'], 'default', 'value' => null],
            [['jenis_pendaftaran'], 'default', 'value' => self::JENIS_PENDAFTARAN_ONLINE],
            [['status'], 'default', 'value' => self::STATUS_TERJADWAL],
            [['kode_antrian', 'nomor_antrian', 'nik', 'id_jadwal'], 'required', 'message' => '{attribute} wajib diisi.'],
            [['nomor_antrian', 'nik', 'id_jadwal', 'dibuat_oleh'], 'integer'],
            [['keluhan'], 'string'],
            [['keluhan'], 'trim'],
            [['waktu_check_in', 'waktu_dipanggil', 'waktu_selesai', 'dibuat_pada', 'diubah_pada'], 'safe'],
            [['kode_antrian'], 'string', 'max' => 32],
            ['jenis_pendaftaran', 'in', 'range' => array_keys(self::optsJenisPendaftaran())],
            ['status', 'in', 'range' => array_keys(self::optsStatus())],
            [
                ['id_jadwal'],
                'exist',
                'skipOnError' => true,
                'targetClass' => JadwalDokter::class,
                'targetAttribute' => ['id_jadwal' => 'id_jadwal'],
            ],
            [
                ['nik'],
                'exist',
                'skipOnError' => true,
                'targetClass' => Pasien::class,
                'targetAttribute' => ['nik' => 'nik'],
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
            'nomor_antrian' => 'Nomor Antrean',
            'nik' => 'NIK Pasien',
            'id_jadwal' => 'Jadwal Dokter',
            'keluhan' => 'Keluhan',
            'jenis_pendaftaran' => 'Jenis Pendaftaran',
            'status' => 'Status Antrean',
            'waktu_check_in' => 'Waktu Check-In',
            'waktu_dipanggil' => 'Waktu Dipanggil',
            'waktu_selesai' => 'Waktu Selesai',
            'dibuat_oleh' => 'Dibuat Oleh',
            'dibuat_pada' => 'Dibuat Pada',
            'diubah_pada' => 'Diubah Pada',
        ];
    }

    public function getDibuatOleh(): ActiveQuery
    {
        return $this->hasOne(User::class, ['id' => 'dibuat_oleh']);
    }

    public function getJadwal(): ActiveQuery
    {
        return $this->hasOne(JadwalDokter::class, ['id_jadwal' => 'id_jadwal']);
    }

    public function getPasien(): ActiveQuery
    {
        return $this->hasOne(Pasien::class, ['nik' => 'nik']);
    }

    /** Alias relasi untuk kompatibilitas kode hasil generator Gii. */
    public function getNik0(): ActiveQuery
    {
        return $this->getPasien();
    }

    public function getRekamMedis(): ActiveQuery
    {
        return $this->hasMany(RekamMedis::class, ['id_reservasi' => 'id_reservasi']);
    }

    /**
     * @return array<string, string>
     */
    public static function optsJenisPendaftaran(): array
    {
        return [
            self::JENIS_PENDAFTARAN_ONLINE => 'Online',
            self::JENIS_PENDAFTARAN_WALK_IN => 'Walk-In',
        ];
    }

    /**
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

    public function getStatusLabel(): string
    {
        return self::optsStatus()[$this->status] ?? $this->status;
    }

    public function getBadgeClass(): string
    {
        return match ($this->status) {
            self::STATUS_MENUNGGU => 'bg-primary',
            self::STATUS_PEMERIKSAAN => 'bg-info text-dark',
            self::STATUS_SELESAI => 'bg-success',
            self::STATUS_BATAL, self::STATUS_TIDAK_HADIR => 'bg-danger',
            default => 'bg-secondary',
        };
    }

    public function isEditableByPatient(): bool
    {
        return in_array($this->status, [self::STATUS_TERJADWAL, self::STATUS_MENUNGGU], true);
    }

    /**
     * Format nomor antrean seperti A-001 berdasarkan poli jadwal.
     */
    public function getNomorAntreanFormatted(): string
    {
        $poli = strtolower((string) ($this->jadwal->layanan->poli->nama_poli ?? ''));
        $prefix = 'K';
        if (str_contains($poli, 'dalam') || str_contains($poli, 'check')) {
            $prefix = 'A';
        } elseif (str_contains($poli, 'umum') || str_contains($poli, 'vaksin')) {
            $prefix = 'B';
        } elseif (str_contains($poli, 'gigi')) {
            $prefix = 'C';
        } elseif (str_contains($poli, 'anak') || str_contains($poli, 'imunisasi')) {
            $prefix = 'D';
        }

        return sprintf('%s-%03d', $prefix, (int) $this->nomor_antrian);
    }
}
