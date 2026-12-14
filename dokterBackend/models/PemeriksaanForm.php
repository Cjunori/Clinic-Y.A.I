<?php

declare(strict_types=1);

namespace dokterBackend\models;

use common\models\RekamMedis;
use common\models\Reservasi;
use Yii;
use yii\base\Model;

/**
 * Form pencatatan hasil pemeriksaan dokter ke tabel `rekam_medis`.
 */
class PemeriksaanForm extends Model
{
    public string $tekanan_darah = '120/80 mmHg';
    public string $suhu_tubuh = '36.6 C';
    public string $diagnosis = '';
    public string $tindakan = '';
    public string $resep = '';
    public string $catatan = '';

    /**
     * {@inheritdoc}
     */
    public function rules(): array
    {
        return [
            [['diagnosis', 'tindakan'], 'required', 'message' => '{attribute} wajib diisi.'],
            [['tekanan_darah', 'suhu_tubuh', 'diagnosis', 'tindakan', 'resep', 'catatan'], 'trim'],
            [['tekanan_darah', 'suhu_tubuh'], 'string', 'max' => 64],
            [['diagnosis', 'tindakan', 'resep', 'catatan'], 'string'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
    {
        return [
            'tekanan_darah' => 'Tekanan Darah',
            'suhu_tubuh' => 'Suhu Tubuh',
            'diagnosis' => 'Diagnosa Medis',
            'tindakan' => 'Tindakan Medis',
            'resep' => 'Resep Obat / Vaksin',
            'catatan' => 'Catatan Tambahan',
        ];
    }

    /**
     * Mengisi nilai awal form dari data RekamMedis yang sudah tersimpan.
     */
    public function loadFromRekamMedis(?RekamMedis $rekam): void
    {
        if ($rekam === null) {
            return;
        }

        $this->diagnosis = (string) ($rekam->diagnosis ?? '');
        $this->tindakan = (string) ($rekam->tindakan ?? '');
        $this->resep = (string) ($rekam->resep ?? '');

        $rawCatatan = (string) $rekam->catatan_pemeriksaan;
        if (preg_match('/^\[Tanda Vital: TD ([^|]+)\| Suhu ([^\]]+)\]\R?(.*)$/s', $rawCatatan, $matches)) {
            $this->tekanan_darah = trim($matches[1]);
            $this->suhu_tubuh = trim($matches[2]);
            $this->catatan = trim($matches[3]);
        } else {
            $this->catatan = $rawCatatan;
        }
    }

    /**
     * Menyimpan hasil pemeriksaan ke `rekam_medis` dan menandai antrean Selesai.
     */
    public function simpan(Reservasi $reservasi, int $idDokter): bool
    {
        if (!$this->validate()) {
            return false;
        }

        $td = $this->tekanan_darah !== '' ? $this->tekanan_darah : '120/80 mmHg';
        $suhu = $this->suhu_tubuh !== '' ? $this->suhu_tubuh : '36.6 C';
        $catatanGabungan = "[Tanda Vital: TD {$td} | Suhu {$suhu}]";
        if ($this->catatan !== '') {
            $catatanGabungan .= "\n" . $this->catatan;
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            $rekam = RekamMedis::findOne(['id_reservasi' => $reservasi->id_reservasi]);
            if ($rekam === null) {
                $rekam = new RekamMedis([
                    'id_reservasi' => $reservasi->id_reservasi,
                    'id_dokter' => $idDokter,
                ]);
            }

            $rekam->catatan_pemeriksaan = $catatanGabungan;
            $rekam->diagnosis = $this->diagnosis;
            $rekam->tindakan = $this->tindakan;
            $rekam->resep = $this->resep !== '' ? $this->resep : null;

            if (!$rekam->save()) {
                throw new \RuntimeException('Gagal menyimpan catatan rekam medis.');
            }

            $now = date('Y-m-d H:i:s');
            $reservasi->status = Reservasi::STATUS_SELESAI;
            if (empty($reservasi->waktu_dipanggil)) {
                $reservasi->waktu_dipanggil = $now;
            }
            $reservasi->waktu_selesai = $now;

            if (!$reservasi->save(false, ['status', 'waktu_dipanggil', 'waktu_selesai'])) {
                throw new \RuntimeException('Gagal memperbarui status antrean menjadi selesai.');
            }

            $transaction->commit();
            return true;
        } catch (\Throwable $e) {
            $transaction->rollBack();
            Yii::error($e, __METHOD__);
            $this->addError('diagnosis', $e->getMessage());
            return false;
        }
    }
}
