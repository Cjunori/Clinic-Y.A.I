<?php

declare(strict_types=1);

namespace common\services;

use Yii;

/**
 * Layanan rekapitulasi laporan kunjungan pasien per periode.
 */
class LaporanService
{
    /**
     * Mengambil ringkasan kunjungan, rekap per dokter/poli, dan rekap per layanan.
     *
     * @return array{
     *     start: string,
     *     end: string,
     *     summary: array<string, int>,
     *     byDoctor: array<int, array<string, mixed>>,
     *     byService: array<int, array<string, mixed>>
     * }
     */
    public function getLaporanKunjungan(string $start, string $end): array
    {
        $db = Yii::$app->db;

        $summaryRow = $db->createCommand(
            "SELECT
                COUNT(*) AS total,
                SUM(CASE WHEN status = 'Selesai' THEN 1 ELSE 0 END) AS selesai,
                SUM(CASE WHEN status IN ('Menunggu', 'Diperiksa') THEN 1 ELSE 0 END) AS aktif,
                SUM(CASE WHEN status = 'Terjadwal' THEN 1 ELSE 0 END) AS terjadwal,
                SUM(CASE WHEN status = 'Dibatalkan' THEN 1 ELSE 0 END) AS dibatalkan
             FROM {{%reservasi}}
             WHERE tanggal BETWEEN :start AND :end",
            [':start' => $start, ':end' => $end]
        )->queryOne();

        $summary = [
            'total' => (int) ($summaryRow['total'] ?? 0),
            'selesai' => (int) ($summaryRow['selesai'] ?? 0),
            'aktif' => (int) ($summaryRow['aktif'] ?? 0),
            'terjadwal' => (int) ($summaryRow['terjadwal'] ?? 0),
            'dibatalkan' => (int) ($summaryRow['dibatalkan'] ?? 0),
        ];

        $byDoctor = $db->createCommand(
            "SELECT
                u.nama AS nama_dokter,
                d.poli,
                d.spesialisasi,
                COUNT(r.id) AS jumlah_kunjungan,
                SUM(CASE WHEN r.status = 'Selesai' THEN 1 ELSE 0 END) AS selesai
             FROM {{%dokter}} d
             INNER JOIN {{%pengguna}} u ON u.id = d.pengguna_id
             LEFT JOIN {{%reservasi}} r ON r.dokter_id = d.id AND r.tanggal BETWEEN :start AND :end
             GROUP BY d.id, u.nama, d.poli, d.spesialisasi
             ORDER BY jumlah_kunjungan DESC, u.nama ASC",
            [':start' => $start, ':end' => $end]
        )->queryAll();

        $byService = $db->createCommand(
            "SELECT
                layanan,
                COUNT(*) AS jumlah
             FROM {{%reservasi}}
             WHERE tanggal BETWEEN :start AND :end AND status != 'Dibatalkan'
             GROUP BY layanan
             ORDER BY jumlah DESC",
            [':start' => $start, ':end' => $end]
        )->queryAll();

        return [
            'start' => $start,
            'end' => $end,
            'summary' => $summary,
            'byDoctor' => $byDoctor,
            'byService' => $byService,
        ];
    }
}
