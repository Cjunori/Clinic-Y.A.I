<?php

declare(strict_types=1);

namespace pasienBackend\models;

use common\models\JadwalDokter;
use common\models\Pasien;
use common\models\Reservasi;
use Yii;
use yii\base\Model;

/**
 * Form pembuatan reservasi jadwal dokter untuk pasien.
 */
class ReservasiForm extends Model
{
    public int $id_jadwal = 0;
    public string $layanan = '';
    public string $tanggal = '';
    public string $keluhan = '';

    /**
     * {@inheritdoc}
     */
    public function rules(): array
    {
        return [
            [['id_jadwal', 'keluhan'], 'required', 'message' => '{attribute} wajib diisi.'],
            ['id_jadwal', 'integer', 'min' => 1],
            ['layanan', 'string', 'max' => 100],
            ['tanggal', 'date', 'format' => 'php:Y-m-d'],
            ['keluhan', 'string', 'min' => 3, 'max' => 1000],
            ['keluhan', 'trim'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
    {
        return [
            'layanan' => 'Layanan',
            'tanggal' => 'Tanggal Kunjungan',
            'id_jadwal' => 'Slot Jadwal Dokter',
            'keluhan' => 'Keluhan Utama / Keperluan Kunjungan',
        ];
    }

    /**
     * Menyimpan reservasi baru dengan validasi kuota slot secara atomik.
     */
    public function simpan(Pasien $pasien): ?Reservasi
    {
        if (!$this->validate()) {
            return null;
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            $jadwal = JadwalDokter::find()
                ->where(['id_jadwal' => $this->id_jadwal, 'aktif' => 1])
                ->one();

            if ($jadwal === null) {
                $this->addError('id_jadwal', 'Jadwal dokter tidak ditemukan atau sedang nonaktif.');
                $transaction->rollBack();
                return null;
            }

            if ($jadwal->tanggal < date('Y-m-d')) {
                $this->addError('id_jadwal', 'Tidak dapat membuat reservasi untuk tanggal yang sudah lewat.');
                $transaction->rollBack();
                return null;
            }

            $occupied = (int) Reservasi::find()
                ->where(['id_jadwal' => $jadwal->id_jadwal])
                ->andWhere(['not in', 'status', [Reservasi::STATUS_BATAL, Reservasi::STATUS_TIDAK_HADIR]])
                ->count();

            if ($occupied >= (int) $jadwal->kuota) {
                $this->addError('id_jadwal', 'Jam yang dipilih sudah penuh. Silakan pilih jam lain.');
                $transaction->rollBack();
                return null;
            }

            $maxNomor = (int) Reservasi::find()
                ->where(['id_jadwal' => $jadwal->id_jadwal])
                ->max('nomor_antrian');

            $reservasi = new Reservasi();
            $reservasi->kode_antrian = 'YAI-' . date('ymd') . '-' . random_int(1000, 9999);
            $reservasi->nomor_antrian = $maxNomor + 1;
            $reservasi->nik = (int) $pasien->nik;
            $reservasi->id_jadwal = (int) $jadwal->id_jadwal;
            $reservasi->keluhan = $this->keluhan;
            $reservasi->jenis_pendaftaran = Reservasi::JENIS_ONLINE;
            $reservasi->status = Reservasi::STATUS_TERJADWAL;
            $reservasi->dibuat_oleh = (int) Yii::$app->user->id;

            if (!$reservasi->save()) {
                $this->addErrors($reservasi->getErrors());
                $transaction->rollBack();
                return null;
            }

            $transaction->commit();
            return $reservasi;
        } catch (\Throwable $e) {
            $transaction->rollBack();
            Yii::error($e, __METHOD__);
            $this->addError('id_jadwal', 'Gagal menyimpan reservasi. Silakan coba lagi.');
            return null;
        }
    }
}
