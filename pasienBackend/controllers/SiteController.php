<?php

declare(strict_types=1);

namespace PasienBackend\controllers;

use common\models\Dokter;
use common\models\Reservasi;
use PasienBackend\models\PatientLoginForm;
use PasienBackend\models\SignupForm;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\ErrorAction;
use yii\web\Response;

/**
 * SiteController untuk Portal Pasien Y.A.I KLINIK.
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
                        'actions' => ['index', 'tentang', 'login', 'signup', 'error'],
                        'allow' => true,
                    ],
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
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
     * Menampilkan halaman Beranda klinik dan pantauan antrean hari ini.
     */
    public function actionIndex(): string
    {
        $today = date('Y-m-d');
        $dokterCount = (int) Dokter::find()->count();

        $todayRow = Yii::$app->db->createCommand(
            "SELECT
                COUNT(r.id_reservasi) AS total_reservasi,
                COALESCE(SUM(CASE WHEN r.status = 'menunggu' THEN 1 ELSE 0 END), 0) AS menunggu,
                COALESCE(SUM(CASE WHEN r.status = 'pemeriksaan' THEN 1 ELSE 0 END), 0) AS diperiksa,
                COALESCE(SUM(CASE WHEN r.status = 'selesai' THEN 1 ELSE 0 END), 0) AS selesai
             FROM {{%reservasi}} r
             INNER JOIN {{%jadwal_dokter}} jd ON jd.id_jadwal = r.id_jadwal
             WHERE jd.tanggal = :today",
            [':today' => $today],
        )->queryOne();

        $activeQueue = Reservasi::find()
            ->alias('r')
            ->joinWith(['jadwal jd', 'jadwal.dokter.user', 'jadwal.layanan.poli'])
            ->where(['jd.tanggal' => $today])
            ->andWhere(['in', 'r.status', [Reservasi::STATUS_MENUNGGU, Reservasi::STATUS_PEMERIKSAAN]])
            ->orderBy(['r.nomor_antrian' => SORT_ASC])
            ->limit(6)
            ->all();

        $doctors = Dokter::find()
            ->with('user')
            ->orderBy(['id_dokter' => SORT_ASC])
            ->limit(4)
            ->all();

        return $this->render('index', [
            'today' => $today,
            'dokterCount' => $dokterCount,
            'todayStats' => [
                'total_reservasi' => (int) ($todayRow['total_reservasi'] ?? 0),
                'menunggu' => (int) ($todayRow['menunggu'] ?? 0),
                'diperiksa' => (int) ($todayRow['diperiksa'] ?? 0),
                'selesai' => (int) ($todayRow['selesai'] ?? 0),
            ],
            'activeQueue' => $activeQueue,
            'doctors' => $doctors,
        ]);
    }

    /**
     * Menampilkan halaman Tentang Kami dan daftar dokter beserta nomor STR.
     */
    public function actionTentang(): string
    {
        $doctors = Dokter::find()
            ->with('user')
            ->orderBy(['id_dokter' => SORT_ASC])
            ->all();

        return $this->render('tentang', [
            'doctors' => $doctors,
        ]);
    }

    /**
     * Login PasienBackend.
     */
    public function actionLogin(): string|Response
    {
        if (!Yii::$app->user->isGuest) {
            return $this->redirect(['/portal/antrean']);
        }

        $this->layout = 'blank';

        $model = new PatientLoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->goBack(['/portal/antrean']);
        }

        $model->password = '';

        return $this->render('login', [
            'model' => $model,
        ]);
    }

    /**
     * Pendaftaran akun PasienBackend baru.
     */
    public function actionSignup(): string|Response
    {
        if (!Yii::$app->user->isGuest) {
            return $this->redirect(['/portal/antrean']);
        }

        $this->layout = 'blank';

        $model = new SignupForm();
        if ($model->load(Yii::$app->request->post())) {
            $user = $model->signup();
            if ($user !== null) {
                Yii::$app->user->login($user, 3600 * 24 * 30);
                Yii::$app->session->setFlash('success', 'Pendaftaran akun PasienBackend berhasil. Selamat datang di Y.A.I KLINIK.');
                return $this->redirect(['/portal/antrean']);
            }
        }

        $model->password = '';
        $model->password_repeat = '';

        return $this->render('signup', [
            'model' => $model,
        ]);
    }

    /**
     * Logout PasienBackend.
     */
    public function actionLogout(): Response
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }
}
