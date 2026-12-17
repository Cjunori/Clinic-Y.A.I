<?php

declare(strict_types=1);

namespace petugasBackend\controllers;

use common\models\PetugasLoginForm;
use common\models\Reservasi;
use common\models\User;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\ErrorAction;
use yii\web\Response;

/**
 * SiteController untuk Portal Petugas Pendaftaran Y.A.I KLINIK.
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
                            return $identity !== null && $identity->role === User::ROLE_PETUGAS;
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
     * Menampilkan Beranda Petugas Pendaftaran yang berfokus pada Antrean & Check-In.
     */
    public function actionIndex(?string $tanggal = null, ?string $q = null, ?string $semua = null): string
    {
        $today = date('Y-m-d');
        $antreanHariIni = (int) Reservasi::find()
            ->alias('r')
            ->innerJoin('{{%jadwal_dokter}} jd', 'jd.id_jadwal = r.id_jadwal')
            ->where(['jd.tanggal' => $today])
            ->count();
        $antreanTerjadwal = (int) Reservasi::find()
            ->alias('r')
            ->innerJoin('{{%jadwal_dokter}} jd', 'jd.id_jadwal = r.id_jadwal')
            ->where(['jd.tanggal' => $today, 'r.status' => Reservasi::STATUS_TERJADWAL])
            ->count();
        $antreanMenunggu = (int) Reservasi::find()
            ->alias('r')
            ->innerJoin('{{%jadwal_dokter}} jd', 'jd.id_jadwal = r.id_jadwal')
            ->where(['jd.tanggal' => $today, 'r.status' => Reservasi::STATUS_MENUNGGU])
            ->count();

        $tampilkanSemua = $semua === '1' || $tanggal === '';
        $tanggalFilter = $tampilkanSemua ? '' : Reservasi::normalizeTanggal($tanggal);
        $search = trim((string) ($q ?? ''));
        $data = Reservasi::cariUntukLoket($tanggalFilter, $tampilkanSemua, $search);

        return $this->render('index', [
            'antreanHariIni' => $antreanHariIni,
            'antreanTerjadwal' => $antreanTerjadwal,
            'antreanMenunggu' => $antreanMenunggu,
            'data' => $data,
            'tanggal' => $tanggalFilter,
            'semua' => $tampilkanSemua,
            'q' => $search,
        ]);
    }

    /**
     * Login Petugas Pendaftaran.
     */
    public function actionLogin(): string|Response
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $this->layout = 'blank';

        $model = new PetugasLoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->goBack();
        }

        $model->password = '';

        return $this->render('login', [
            'model' => $model,
        ]);
    }

    /**
     * Logout Petugas Pendaftaran.
     */
    public function actionLogout(): Response
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }
}
