<?php

declare(strict_types=1);

namespace PasienBackend\controllers;

use common\models\Layanan;
use yii\web\Controller;
use yii\web\Response;

/**
 * LayananController menampilkan layanan klinik: Vaksin, Medcheck, dan Poli Umum & Spesialis.
 */
class LayananController extends Controller
{
    /**
     * Mengarahkan rute default layanan ke Medical Check-Up.
     */
    public function actionIndex(): Response
    {
        return $this->redirect(['medcheck']);
    }

    /**
     * Menampilkan layanan Vaksinasi.
     */
    public function actionVaksin(): string
    {
        return $this->renderLayanan('vaksin');
    }

    /**
     * Menampilkan layanan Medical Check-Up.
     */
    public function actionMedcheck(): string
    {
        return $this->renderLayanan('medcheck');
    }

    /**
     * Menampilkan layanan Poli Umum dan Spesialis.
     */
    public function actionPoli(): string
    {
        return $this->renderLayanan('poli');
    }

    private function renderLayanan(string $tab): string
    {
        $catalog = $this->getServiceCatalog();
        $data = $catalog[$tab] ?? $catalog['medcheck'];
        $layananDb = Layanan::find()
            ->alias('l')
            ->joinWith('poli')
            ->where(['l.aktif' => 1])
            ->orderBy(['l.id_layanan' => SORT_ASC])
            ->all();

        return $this->render('index', [
            'activeTab' => $tab,
            'data' => $data,
            'layananDb' => $layananDb,
        ]);
    }

    /**
     * Data paket layanan sesuai konten Y.A.I KLINIK.
     *
     * @return array<string, array<string, mixed>>
     */
    private function getServiceCatalog(): array
    {
        return [
            'medcheck' => [
                'kicker' => 'Layanan 01 · Pemeriksaan Kesehatan Menyeluruh',
                'title' => 'Medical Check-Up Y.A.I KLINIK',
                'subtitle' => 'Deteksi dini kesehatan metabolik, jantung, fungsi organ, dan kelayakan kerja dengan hasil laboratorium tersimpan rapi di riwayat kunjungan Anda.',
                'filterKeyword' => 'Check',
                'packages' => [
                    [
                        'name' => 'MCU Dasar (Basic)',
                        'price' => 'Rp 350.000',
                        'duration' => '45 menit',
                        'items' => [
                            'Pemeriksaan fisik dokter & tanda vital lengkap',
                            'Hematologi rutin (darah lengkap)',
                            'Gula darah puasa & kolesterol total',
                            'Urinalisis lengkap',
                        ],
                    ],
                    [
                        'name' => 'MCU Lengkap (Komprehensif)',
                        'price' => 'Rp 890.000',
                        'duration' => '90 menit',
                        'items' => [
                            'Semua pemeriksaan Paket MCU Dasar',
                            'Profil lipid lengkap (HDL, LDL, Trigliserida)',
                            'Fungsi hati (SGOT/SGPT) & fungsi ginjal (Ureum/Kreatinin)',
                            'Rekam jantung (EKG 12-lead) & konsultasi Sp.PD',
                        ],
                    ],
                    [
                        'name' => 'MCU Pra-Kerja / Kampus',
                        'price' => 'Rp 275.000',
                        'duration' => '35 menit',
                        'items' => [
                            'Pemeriksaan fisik & buta warna (Ishihara)',
                            'Tekanan darah, tinggi & berat badan (IMT)',
                            'Surat keterangan sehat resmi Y.A.I KLINIK',
                        ],
                    ],
                ],
                'prepNotes' => [
                    'Berpuasa 8–10 jam sebelum pengambilan sampel darah (air putih diperbolehkan).',
                    'Bawa kartu identitas (KTP/KTM) dan hasil lab terdahulu bila ada.',
                    'Gunakan pakaian berlengan longgar untuk memudahkan pengambilan sampel darah.',
                ],
            ],
            'vaksin' => [
                'kicker' => 'Layanan 02 · Imunisasi Dewasa, Anak & Perjalanan',
                'title' => 'Layanan Vaksinasi Y.A.I KLINIK',
                'subtitle' => 'Perlindungan imunisasi dengan rantai dingin (cold chain) terpantau, skrining kondisi medis oleh dokter sebelum penyuntikan, dan catatan vaksinasi digital.',
                'filterKeyword' => 'Vaksin',
                'packages' => [
                    [
                        'name' => 'Vaksin Influenza Kuadrivalen',
                        'price' => 'Rp 320.000',
                        'duration' => '20 menit',
                        'items' => [
                            'Perlindungan terhadap 4 strain virus influenza musiman',
                            'Direkomendasikan 1 kali setiap tahun untuk dewasa & lansia',
                            'Termasuk skrining dokter & observasi 15 menit',
                        ],
                    ],
                    [
                        'name' => 'Vaksin HPV (Gardasil 9 / 4)',
                        'price' => 'Rp 1.450.000',
                        'duration' => '25 menit',
                        'items' => [
                            'Pencegahan kanker serviks dan infeksi HPV risiko tinggi',
                            'Konsultasi jadwal dosis ke-1, ke-2, dan ke-3',
                            'Kartu catatan riwayat dosis tersimpan di akun PasienBackend',
                        ],
                    ],
                    [
                        'name' => 'Imunisasi Anak & Perjalanan',
                        'price' => 'Mulai Rp 280.000',
                        'duration' => '30 menit',
                        'items' => [
                            'DPT, Polio, MMR, Hepatitis A/B, serta vaksin Tifoid',
                            'Ditangani langsung oleh Dokter Spesialis Anak / Dokter Umum',
                            'Penerbitan surat keterangan imunisasi resmi',
                        ],
                    ],
                ],
                'prepNotes' => [
                    'Pastikan kondisi tubuh tidak sedang demam tinggi (> 38°C) saat hari vaksinasi.',
                    'Informasikan riwayat alergi obat atau reaksi vaksin sebelumnya kepada dokter.',
                    'Dianjurkan beristirahat 15 menit di ruang observasi klinik setelah vaksinasi.',
                ],
            ],
            'poli' => [
                'kicker' => 'Layanan 03 · Konsultasi Dokter Harian',
                'title' => 'Poli Umum, Gigi, Anak & Penyakit Dalam',
                'subtitle' => 'Penanganan keluhan akut, kontrol penyakit kronis, kesehatan gigi, dan tumbuh kembang anak dengan alokasi kuota waktu yang menjaga ketepatan jadwal.',
                'filterKeyword' => '',
                'packages' => [
                    [
                        'name' => 'Poli Umum',
                        'price' => 'Rp 95.000',
                        'duration' => '20 menit',
                        'items' => [
                            'Konsultasi keluhan demam, batuk, infeksi ringan, dan luka',
                            'Pemeriksaan tekanan darah & suhu tubuh',
                            'Resep elektronik dan catatan perawatan lanjutan',
                        ],
                    ],
                    [
                        'name' => 'Poli Penyakit Dalam (Sp.PD)',
                        'price' => 'Rp 220.000',
                        'duration' => '30 menit',
                        'items' => [
                            'Evaluasi hipertensi, diabetes, kolesterol, dan gangguan lambung',
                            'Pembacaan hasil laboratorium dan penyesuaian terapi',
                            'Rencana pemantauan berkala di riwayat kunjungan',
                        ],
                    ],
                    [
                        'name' => 'Poli Gigi & Poli Anak (Sp.A)',
                        'price' => 'Mulai Rp 180.000',
                        'duration' => '30 menit',
                        'items' => [
                            'Pembersihan karang gigi (scaling), tambal estetis, pemeriksaan gigi',
                            'Konsultasi tumbuh kembang anak, gizi, dan keluhan pediatri',
                            'Ruang periksa ramah keluarga dan higienis',
                        ],
                    ],
                ],
                'prepNotes' => [
                    'Pilih slot jam praktik dokter yang masih memiliki kuota tersedia.',
                    'Tuliskan keluhan utama secara ringkas saat melakukan reservasi online.',
                    'Datang 10 menit sebelum slot jam untuk proses check-in petugas pendaftaran.',
                ],
            ],
        ];
    }
}
