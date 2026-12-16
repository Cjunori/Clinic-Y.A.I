<?php

declare(strict_types=1);

namespace dokterBackend\controllers;

use common\models\Dokter;
use common\models\JadwalDokter;
use common\models\DokterLoginForm;
use common\models\Reservasi;
use common\models\User;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\ErrorAction;
use yii\web\Response;

/**
 * SiteController untuk Portal Dokter Y.A.I KLINIK.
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
                            return $identity !== null && $identity->role === User::ROLE_DOKTER;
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
     * Menampilkan Beranda Dokter sesuai fungsi portal pribadi dokter pada y.a.i-klinik
     * (hanya Jadwal Praktik dan Konsultasi).
     */
    public function actionIndex(): string
    {
        $dokter = Dokter::findOne(['id_user' => Yii::$app->user->id]);
        $today = date('Y-m-d');

        $totalJadwal = 0;
        $totalJadwalAktif = 0;
        $konsultasiHariIni = 0;
        $konsultasiMenunggu = 0;
        $konsultasiDiperiksa = 0;
        $konsultasiSelesai = 0;

        if ($dokter !== null) {
            $totalJadwal = (int) JadwalDokter::find()
                ->where(['id_dokter' => $dokter->id_dokter])
                ->count();
            $totalJadwalAktif = (int) JadwalDokter::find()
                ->where(['id_dokter' => $dokter->id_dokter, 'aktif' => 1])
                ->count();

            $konsultasiHariIni = (int) Reservasi::find()
                ->alias('r')
                ->innerJoin('{{%jadwal_dokter}} jd', 'jd.id_jadwal = r.id_jadwal')
                ->where(['jd.id_dokter' => $dokter->id_dokter, 'jd.tanggal' => $today])
                ->andWhere(['not in', 'r.status', [Reservasi::STATUS_BATAL, Reservasi::STATUS_TIDAK_HADIR]])
                ->count();

            $konsultasiMenunggu = (int) Reservasi::find()
                ->alias('r')
                ->innerJoin('{{%jadwal_dokter}} jd', 'jd.id_jadwal = r.id_jadwal')
                ->where([
                    'jd.id_dokter' => $dokter->id_dokter,
                    'jd.tanggal' => $today,
                    'r.status' => Reservasi::STATUS_MENUNGGU,
                ])
                ->count();

            $konsultasiDiperiksa = (int) Reservasi::find()
                ->alias('r')
                ->innerJoin('{{%jadwal_dokter}} jd', 'jd.id_jadwal = r.id_jadwal')
                ->where([
                    'jd.id_dokter' => $dokter->id_dokter,
                    'jd.tanggal' => $today,
                    'r.status' => Reservasi::STATUS_PEMERIKSAAN,
                ])
                ->count();

            $konsultasiSelesai = (int) Reservasi::find()
                ->alias('r')
                ->innerJoin('{{%jadwal_dokter}} jd', 'jd.id_jadwal = r.id_jadwal')
                ->where([
                    'jd.id_dokter' => $dokter->id_dokter,
                    'jd.tanggal' => $today,
                    'r.status' => Reservasi::STATUS_SELESAI,
                ])
                ->count();
        }

        return $this->render('index', [
            'dokter' => $dokter,
            'totalJadwal' => $totalJadwal,
            'totalJadwalAktif' => $totalJadwalAktif,
            'konsultasiHariIni' => $konsultasiHariIni,
            'konsultasiMenunggu' => $konsultasiMenunggu,
            'konsultasiDiperiksa' => $konsultasiDiperiksa,
            'konsultasiSelesai' => $konsultasiSelesai,
        ]);
    }

    /**
     * Login Dokter.
     */
    public function actionLogin(): string|Response
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $this->layout = 'blank';

        $model = new DokterLoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->goBack();
        }

        $model->password = '';

        return $this->render('login', [
            'model' => $model,
        ]);
    }

    /**
     * Logout Dokter.
     */
    public function actionLogout(): Response
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }
}
