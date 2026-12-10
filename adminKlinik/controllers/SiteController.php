<?php

declare(strict_types=1);

namespace adminKlinik\controllers;

use common\adminKlinikModels\Dokter;
use common\adminKlinikModels\JadwalDokter;
use common\adminKlinikModels\LoginForm;
use common\adminKlinikModels\User;
use common\adminKlinikModels\TiketCs;
use common\services\LaporanService;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\ErrorAction;
use yii\web\Response;

/**
 * SiteController untuk Portal Admin Klinik Y.A.I KLINIK.
 */
class SiteController extends Controller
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
                        'actions' => ['login', 'error'],
                        'allow' => true,
                    ],
                    [
                        'actions' => ['logout', 'index'],
                        'allow' => true,
                        'roles' => ['@'],
                        'matchCallback' => static function (): bool {
                            /** @var User|null $identity */
                            $identity = Yii::$app->user->identity;
                            return $identity !== null && $identity->role === User::ROLE_ADMIN;
                        },
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions(): array
    {
        return [
            'error' => [
                'class' => ErrorAction::class,
            ],
        ];
    }

    /**
     * Menampilkan Beranda Admin Klinik sesuai tugasnya
     * (Jadwal Dokter, Laporan Kunjungan, dan Tiket Customer Service).
     */
    public function actionIndex(): string
    {
        $totalDokter = (int) Dokter::find()->count();
        $totalJadwal = (int) JadwalDokter::find()->count();
        $totalJadwalAktif = (int) JadwalDokter::find()->where(['aktif' => 1])->count();

        $start = date('Y-m-d', strtotime('-14 days'));
        $end = date('Y-m-d', strtotime('+7 days'));
        $laporanService = new LaporanService();
        $laporan = $laporanService->getLaporanKunjungan($start, $end);

        $tiketBaru = (int) TiketCs::find()->where(['status' => TiketCs::STATUS_BARU])->count();
        $tiketDiproses = (int) TiketCs::find()->where(['status' => TiketCs::STATUS_DIPROSES])->count();
        $tiketTotal = (int) TiketCs::find()->count();

        return $this->render('index', [
            'totalDokter' => $totalDokter,
            'totalJadwal' => $totalJadwal,
            'totalJadwalAktif' => $totalJadwalAktif,
            'laporan' => $laporan,
            'tiketBaru' => $tiketBaru,
            'tiketDiproses' => $tiketDiproses,
            'tiketTotal' => $tiketTotal,
        ]);
    }

    /**
     * Login Admin Klinik.
     */
    public function actionLogin(): string|Response
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $this->layout = 'blank';

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->goBack();
        }

        $model->password = '';

        return $this->render('login', [
            'model' => $model,
        ]);
    }

    /**
     * Logout Admin Klinik.
     */
    public function actionLogout(): Response
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }
}
