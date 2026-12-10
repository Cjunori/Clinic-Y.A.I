<?php

declare(strict_types=1);

namespace common\services;

use Yii;

/** Rekap reservasi berdasarkan tanggal jadwal praktik pada database klinik. */
class LaporanService
{
    /**
     * @return array{start:string,end:string,summary:array<string,int>,byDoctor:array<int,array<string,mixed>>,byService:array<int,array<string,mixed>>}
     */
    public function getLaporanKunjungan(string $start, string $end): array
    {
        $db = Yii::$app->db;

        $summaryRow = $db->createCommand(
            "SELECT
                COUNT(r.id_reservasi) AS total,
                COALESCE(SUM(CASE WHEN r.status = 'selesai' THEN 1 ELSE 0 END), 0) AS selesai,
                COALESCE(SUM(CASE WHEN r.status IN ('menunggu', 'pemeriksaan') THEN 1 ELSE 0 END), 0) AS aktif,
                COALESCE(SUM(CASE WHEN r.status = 'terjadwal' THEN 1 ELSE 0 END), 0) AS terjadwal,
                COALESCE(SUM(CASE WHEN r.status = 'batal' THEN 1 ELSE 0 END), 0) AS dibatalkan
             FROM {{%reservasi}} r
             INNER JOIN {{%jadwal_dokter}} jd ON jd.id_jadwal = r.id_jadwal
             WHERE jd.tanggal BETWEEN :start AND :end",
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
                COALESCE(u.username, CONCAT('Dokter #', d.id_dokter)) AS username_dokter,
                p.username_poli AS poli,
                d.spesialisasi,
                COUNT(r.id_reservasi) AS jumlah_kunjungan,
                COALESCE(SUM(CASE WHEN r.status = 'selesai' THEN 1 ELSE 0 END), 0) AS selesai
             FROM {{%reservasi}} r
             INNER JOIN {{%jadwal_dokter}} jd ON jd.id_jadwal = r.id_jadwal
             INNER JOIN {{%dokter}} d ON d.id_dokter = jd.id_dokter
             LEFT JOIN {{%user}} u ON u.id = d.id_user
             INNER JOIN {{%layanan}} l ON l.id_layanan = jd.id_layanan
             INNER JOIN {{%poli}} p ON p.id_poli = l.id_poli
             WHERE jd.tanggal BETWEEN :start AND :end
             GROUP BY d.id_dokter, u.username, p.id_poli, p.username_poli, d.spesialisasi
             ORDER BY jumlah_kunjungan DESC, username_dokter ASC",
            [':start' => $start, ':end' => $end]
        )->queryAll();

        $byService = $db->createCommand(
            "SELECT
                l.username_layanan AS layanan,
                COUNT(r.id_reservasi) AS jumlah
             FROM {{%reservasi}} r
             INNER JOIN {{%jadwal_dokter}} jd ON jd.id_jadwal = r.id_jadwal
             INNER JOIN {{%layanan}} l ON l.id_layanan = jd.id_layanan
             WHERE jd.tanggal BETWEEN :start AND :end
               AND r.status <> 'batal'
             GROUP BY l.id_layanan, l.username_layanan
             ORDER BY jumlah DESC, l.username_layanan ASC",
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