<?php

declare(strict_types=1);

namespace backend\controllers;

use common\models\Pengguna;
use common\services\LaporanService;
use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;

/**
 * LaporanController menampilkan laporan kunjungan pasien per periode dan ekspor CSV.
 */
class LaporanController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                        'matchCallback' => static function (): bool {
                            /** @var Pengguna|null $identity */
                            $identity = Yii::$app->user->identity;
                            return $identity !== null && $identity->peran === Pengguna::ROLE_ADMIN;
                        },
                    ],
                ],
            ],
        ];
    }

    /**
     * Mengarahkan rute default ke halaman laporan kunjungan.
     */
    public function actionIndex(): Response
    {
        return $this->redirect(['index2']);
    }

    /**
     * Menampilkan laporan kunjungan pasien per periode.
     */
    public function actionIndex2(?string $start = null, ?string $end = null): string
    {
        [$startDate, $endDate] = $this->resolvePeriod($start, $end);

        $service = new LaporanService();
        $report = $service->getLaporanKunjungan($startDate, $endDate);

        return $this->render('index2', [
            'report' => $report,
        ]);
    }

    /**
     * Mengekspor laporan kunjungan per dokter ke berkas CSV.
     */
    public function actionExportCsv(?string $start = null, ?string $end = null): Response
    {
        [$startDate, $endDate] = $this->resolvePeriod($start, $end);

        $service = new LaporanService();
        $report = $service->getLaporanKunjungan($startDate, $endDate);

        $handle = fopen('php://temp', 'r+');
        fputcsv($handle, ['Dokter', 'Poli', 'Total Kunjungan', 'Selesai']);
        foreach ($report['byDoctor'] as $row) {
            fputcsv($handle, [
                $row['nama_dokter'],
                $row['poli'],
                (int) $row['jumlah_kunjungan'],
                (int) ($row['selesai'] ?? 0),
            ]);
        }
        rewind($handle);
        $csv = (string) stream_get_contents($handle);
        fclose($handle);

        $filename = "laporan-kunjungan-yai-klinik-{$startDate}_{$endDate}.csv";

        return Yii::$app->response->sendContentAsFile($csv, $filename, [
            'mimeType' => 'text/csv; charset=utf-8',
        ]);
    }

    /**
     * Memvalidasi dan menentukan rentang tanggal laporan.
     *
     * @return array{0: string, 1: string}
     */
    private function resolvePeriod(?string $start, ?string $end): array
    {
        $startDate = ($start !== null && preg_match('/^\d{4}-\d{2}-\d{2}$/', $start))
            ? $start
            : date('Y-m-d', strtotime('-14 days'));
        $endDate = ($end !== null && preg_match('/^\d{4}-\d{2}-\d{2}$/', $end))
            ? $end
            : date('Y-m-d', strtotime('+7 days'));

        if ($startDate > $endDate) {
            [$startDate, $endDate] = [$endDate, $startDate];
        }

        return [$startDate, $endDate];
    }
}
