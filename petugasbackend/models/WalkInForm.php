<?php

declare(strict_types=1);

namespace petugasBackend\models;

use common\models\JadwalDokter;
use common\models\Pasien;
use common\models\Reservasi;
use common\models\User;
use Yii;
use yii\base\Model;

/**
 * Form pendaftaran pasien Walk-In dan check-in otomatis untuk Portal Petugas Pendaftaran.
 */
class WalkInForm extends Model
{
    public string $nik = '';
    public string $nama = '';
    public string $email = '';
    public string $no_telp = '';
    public string $alamat = '';
    public string $tgl_lahir = '';
    public string $id_jadwal = '';
    public string $keluhan = '';

    /**
     * {@inheritdoc}
     */
    public function rules(): array
    {
        return [
            [['nik', 'nama', 'id_jadwal', 'keluhan'], 'required', 'message' => '{attribute} wajib diisi.'],
            [['nik', 'nama', 'email', 'no_telp', 'alamat', 'tgl_lahir', 'keluhan'], 'trim'],
            [['nik'], 'integer', 'min' => 1, 'max' => 2147483647, 'message' => 'NIK harus berupa angka valid (maksimal 2147483647).'],
            [['no_telp'], 'integer', 'min' => 1, 'max' => 2147483647, 'message' => 'No. HP harus berupa angka valid (maksimal 2147483647).'],
            [['nama', 'email'], 'string', 'max' => 255],
            [['email'], 'email', 'message' => 'Format alamat email tidak valid.'],
            [['alamat'], 'string', 'max' => 32],
            [['tgl_lahir'], 'date', 'format' => 'php:Y-m-d'],
            [['keluhan'], 'string'],
            [
                ['id_jadwal'],
                'exist',
                'targetClass' => JadwalDokter::class,
                'targetAttribute' => ['id_jadwal' => 'id_jadwal'],
                'message' => 'Jadwal praktik tidak ditemukan.',
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
    {
        return [
            'nik' => 'NIK Pasien',
            'nama' => 'Nama Lengkap Pasien',
            'email' => 'Email (Opsional)',
            'no_telp' => 'No. HP (Opsional)',
            'alamat' => 'Alamat Singkat (Opsional)',
            'tgl_lahir' => 'Tanggal Lahir (Opsional)',
            'id_jadwal' => 'Pilih Dokter & Jam Tersedia',
            'keluhan' => 'Keluhan',
        ];
    }

    /**
     * Menyimpan pasien walk-in (jika belum ada) dan menerbitkan antrean dengan status Menunggu.
     */
    public function simpanWalkIn(int $petugasUserId): ?Reservasi
    {
        if (!$this->validate()) {
            return null;
        }

        $jadwal = JadwalDokter::find()
            ->with(['dokter.user', 'layanan.poli'])
            ->where(['id_jadwal' => (int) $this->id_jadwal, 'aktif' => 1])
            ->one();

        if ($jadwal === null) {
            $this->addError('id_jadwal', 'Jadwal dokter tidak ditemukan atau sedang nonaktif.');
            return null;
        }

        if ($jadwal->getSisaKuota() <= 0) {
            $this->addError('id_jadwal', 'Jam yang dipilih sudah penuh. Silakan pilih jam lain.');
            return null;
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            $nikInt = (int) $this->nik;
            $pasien = Pasien::findOne(['nik' => $nikInt]);

            if ($pasien === null) {
                $user = $this->resolveOrCreateUser($nikInt);

                $pasien = new Pasien([
                    'nik' => $nikInt,
                    'alamat' => $this->alamat !== '' ? $this->alamat : null,
                    'tgl_lahir' => $this->tgl_lahir !== '' ? $this->tgl_lahir : null,
                    'no_telp' => $this->no_telp !== '' ? (int) $this->no_telp : null,
                    'id_user' => $user->id,
                ]);

                if (!$pasien->save()) {
                    throw new \RuntimeException('Gagal menyimpan data pasien.');
                }
            } else {
                $dirty = false;
                if ($pasien->alamat === null && $this->alamat !== '') {
                    $pasien->alamat = $this->alamat;
                    $dirty = true;
                }
                if ($pasien->tgl_lahir === null && $this->tgl_lahir !== '') {
                    $pasien->tgl_lahir = $this->tgl_lahir;
                    $dirty = true;
                }
                if ($pasien->no_telp === null && $this->no_telp !== '') {
                    $pasien->no_telp = (int) $this->no_telp;
                    $dirty = true;
                }
                if ($dirty && !$pasien->save()) {
                    throw new \RuntimeException('Gagal memperbarui data pasien.');
                }
            }

            $nomorAntrian = Reservasi::generateNomorAntrianBerikutnya($jadwal->tanggal);
            $namaPoli = $jadwal->layanan->poli->nama_poli ?? 'Klinik';
            $kodeAntrian = Reservasi::formatKodeAntrian($namaPoli, $nomorAntrian);

            $reservasi = new Reservasi([
                'kode_antrian' => $kodeAntrian,
                'nomor_antrian' => $nomorAntrian,
                'nik' => $pasien->nik,
                'id_jadwal' => $jadwal->id_jadwal,
                'keluhan' => $this->keluhan,
                'jenis_pendaftaran' => Reservasi::JENIS_WALK_IN,
                'status' => Reservasi::STATUS_MENUNGGU,
                'waktu_check_in' => date('Y-m-d H:i:s'),
                'dibuat_oleh' => $petugasUserId,
            ]);

            if (!$reservasi->save()) {
                throw new \RuntimeException('Gagal menyimpan reservasi walk-in.');
            }

            $transaction->commit();
            return $reservasi;
        } catch (\Throwable $e) {
            $transaction->rollBack();
            Yii::error($e, __METHOD__);
            $this->addError('nik', $e->getMessage());
            return null;
        }
    }

    /**
     * Mengambil atau membuat akun user pasien agar nama pasien tampil di antrean.
     */
    private function resolveOrCreateUser(int $nikInt): User
    {
        $normalizedEmail = $this->email !== ''
            ? strtolower($this->email)
            : 'walkin.' . $nikInt . '.' . time() . '@yaiklinik.id';

        $existingByEmail = User::findOne(['email' => $normalizedEmail]);
        if ($existingByEmail !== null) {
            return $existingByEmail;
        }

        $username = $this->nama;
        if (User::find()->where(['username' => $username])->exists()) {
            $username = $this->nama . ' (' . $nikInt . ')';
            if (User::find()->where(['username' => $username])->exists()) {
                $username = $this->nama . ' ' . time();
            }
        }

        $user = new User();
        $user->username = $username;
        $user->email = $normalizedEmail;
        $user->role = User::ROLE_PASIEN;
        $user->status = 10;
        $user->auth_key = Yii::$app->security->generateRandomString();
        $user->setPassword(Yii::$app->security->generateRandomString(12));
        $user->created_at = time();
        $user->updated_at = time();

        if (!$user->save()) {
            throw new \RuntimeException('Gagal membuat akun pasien walk-in.');
        }

        return $user;
    }
}
