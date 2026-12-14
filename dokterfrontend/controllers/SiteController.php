<?php

declare(strict_types=1);

namespace dokterfrontend\controllers;

use common\models\LoginForm;
use dokterfrontend\models\ContactForm;
use dokterfrontend\models\PasswordResetRequestForm;
use dokterfrontend\models\ResendVerificationEmailForm;
use dokterfrontend\models\ResetPasswordForm;
use dokterfrontend\models\SignupForm;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\ErrorAction;
use yii\web\Response;

/**
 * Site controller for dokterfrontend.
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
                'only' => ['logout', 'signup'],
                'rules' => [
                    [
                        'actions' => ['signup'],
                        'allow' => true,
                        'roles' => ['?'],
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
     * Displays homepage.
     */
    public function actionIndex(): string
    {
        return $this->render('index');
    }

    /**
     * Displays doctor schedule page.
     */
    public function actionJadwal(): string
    {
        $jadwalPraktik = [
            [
                'hari' => 'Senin',
                'poli' => 'Poli Umum',
                'jam' => '08.00 – 13.00 WIB',
                'status' => 'Aktif',
            ],
            [
                'hari' => 'Rabu',
                'poli' => 'Poli Umum',
                'jam' => '13.00 – 17.00 WIB',
                'status' => 'Aktif',
            ],
            [
                'hari' => 'Jumat',
                'poli' => 'Poli Konsultasi',
                'jam' => '09.00 – 14.00 WIB',
                'status' => 'Aktif',
            ],
        ];

        return $this->render('jadwal', [
            'jadwalPraktik' => $jadwalPraktik,
        ]);
    }

    /**
     * Logs in a doctor user.
     */
    public function actionLogin(): Response|string
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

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
     * Logs out the current user.
     */
    public function actionLogout(): Response
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }

    /**
     * Displays contact page.
     */
    public function actionContact(): Response|string
    {
        $model = new ContactForm();
        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            if ($model->sendEmail(Yii::$app->params['adminEmail'] ?? 'admin@example.com')) {
                Yii::$app->session->setFlash('success', 'Terima kasih telah menghubungi kami. Pesan kamu sudah terkirim.');
            } else {
                Yii::$app->session->setFlash('error', 'Terjadi kesalahan saat mengirim pesan.');
            }

            return $this->refresh();
        }

        return $this->render('contact', [
            'model' => $model,
        ]);
    }

    /**
     * Displays about page.
     */
    public function actionAbout(): string
    {
        return $this->render('about');
    }

    /**
     * Signs user up.
     */
    public function actionSignup(): Response|string
    {
        $model = new SignupForm();
        if ($model->load(Yii::$app->request->post()) && $model->signup()) {
            Yii::$app->session->setFlash('success', 'Pendaftaran berhasil. Silakan periksa email untuk verifikasi akun.');

            return $this->goHome();
        }

        return $this->render('signup', [
            'model' => $model,
        ]);
    }

    /**
     * Requests password reset.
     */
    public function actionRequestPasswordReset(): Response|string
    {
        $model = new PasswordResetRequestForm();
        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            if ($model->sendEmail()) {
                Yii::$app->session->setFlash('success', 'Periksa email kamu untuk petunjuk reset kata sandi.');

                return $this->goHome();
            }

            Yii::$app->session->setFlash('error', 'Maaf, kami tidak dapat mereset kata sandi untuk alamat email tersebut.');
        }

        return $this->render('requestPasswordResetToken', [
            'model' => $model,
        ]);
    }

    /**
     * Resets password.
     */
    public function actionResetPassword(string $token): Response|string
    {
        $model = new ResetPasswordForm($token);
        if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->resetPassword()) {
            Yii::$app->session->setFlash('success', 'Kata sandi baru berhasil disimpan.');

            return $this->goHome();
        }

        return $this->render('resetPassword', [
            'model' => $model,
        ]);
    }

    /**
     * Resends verification email.
     */
    public function actionResendVerificationEmail(): Response|string
    {
        $model = new ResendVerificationEmailForm();
        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            if ($model->sendEmail()) {
                Yii::$app->session->setFlash('success', 'Periksa email kamu untuk petunjuk verifikasi akun.');

                return $this->goHome();
            }

            Yii::$app->session->setFlash('error', 'Maaf, kami tidak dapat mengirim ulang email verifikasi untuk alamat email tersebut.');
        }

        return $this->render('resendVerificationEmail', [
            'model' => $model,
        ]);
    }
}