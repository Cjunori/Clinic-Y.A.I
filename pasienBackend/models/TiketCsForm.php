<?php

declare(strict_types=1);

namespace PasienBackend\models;

use common\models\Pasien;
use common\models\PesanCustomerService;
use common\models\TiketCs;
use Yii;
use yii\base\Model;

/**
 * Form pembuatan tiket Customer Service oleh PasienBackend.
 */
class TiketCsForm extends Model
{
    public string $kategori = 'Informasi Jadwal & Reservasi';
    public string $subjek = '';
    public string $pesan = '';

    /**
     * {@inheritdoc}
     */
    public function rules(): array
    {
        return [
            [['kategori', 'subjek', 'pesan'], 'required', 'message' => '{attribute} wajib diisi.'],
            [['kategori', 'subjek', 'pesan'], 'trim'],
            ['kategori', 'string', 'max' => 80],
            ['subjek', 'string', 'max' => 180],
            ['pesan', 'string', 'min' => 5],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
    {
        return [
            'kategori' => 'Kategori Bantuan',
            'subjek' => 'Subjek Pertanyaan',
            'pesan' => 'Pesan atau Pertanyaan',
        ];
    }

    /**
     * Daftar pilihan kategori Customer Service sesuai Y.A.I KLINIK.
     *
     * @return array<string, string>
     */
    public static function kategoriOptions(): array
    {
        return [
            'Informasi Jadwal & Reservasi' => 'Informasi Jadwal & Reservasi',
            'Medical Check-Up' => 'Medical Check-Up',
            'Vaksinasi' => 'Vaksinasi',
            'Kendala Akun & Teknis' => 'Kendala Akun & Teknis',
            'Saran & Masukan' => 'Saran & Masukan',
        ];
    }

    /**
     * Menyimpan tiket dan pesan awal ke tabel `tiket_customer_service` dan `pesan_customer_service`.
     */
    public function kirim(Pasien $PasienBackend, int $userId): ?TiketCs
    {
        if (!$this->validate()) {
            return null;
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            $tiket = new TiketCs();
            $tiket->kode_tiket = 'CS-' . date('ymd') . '-' . random_int(1000, 9999);
            $tiket->nik = (int) $PasienBackend->nik;
            $tiket->kategori = $this->kategori;
            $tiket->subjek = $this->subjek;
            $tiket->status = TiketCs::STATUS_BARU;

            if (!$tiket->save()) {
                $this->addErrors($tiket->getErrors());
                $transaction->rollBack();
                return null;
            }

            $pesan = new PesanCustomerService([
                'id_tiket' => $tiket->id_tiket,
                'id_pengguna' => $userId,
                'pesan' => $this->pesan,
            ]);

            if (!$pesan->save()) {
                $this->addErrors($pesan->getErrors());
                $transaction->rollBack();
                return null;
            }

            $transaction->commit();
            return $tiket;
        } catch (\Throwable $e) {
            $transaction->rollBack();
            Yii::error($e, __METHOD__);
            $this->addError('pesan', 'Gagal mengirim tiket Customer Service.');
            return null;
        }
    }
}
