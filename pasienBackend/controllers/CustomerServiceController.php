<?php

declare(strict_types=1);

namespace PasienBackend\controllers;

use common\models\Pasien;
use common\models\PesanCustomerService;
use common\models\TiketCs;
use PasienBackend\models\TiketCsForm;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\web\Response;

/**
 * CustomerServiceController menyediakan FAQ, kontak klinik, dan tiket CS PasienBackend.
 */
class CustomerServiceController extends Controller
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
                        'actions' => ['index', 'index2'],
                        'allow' => true,
                    ],
                    [
                        'actions' => ['view', 'balas'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'balas' => ['post'],
                ],
            ],
        ];
    }

    /**
     * Mengarahkan rute default ke halaman Customer Service.
     */
    public function actionIndex(): Response
    {
        return $this->redirect(['index2']);
    }

    /**
     * Menampilkan kontak klinik, FAQ, formulir kirim tiket CS, dan riwayat tiket PasienBackend.
     */
    public function actionIndex2(): string|Response
    {
        $model = new TiketCsForm();
        $PasienBackend = !Yii::$app->user->isGuest
            ? Pasien::findOne(['id_user' => Yii::$app->user->id])
            : null;

        if ($this->request->isPost) {
            if (Yii::$app->user->isGuest) {
                Yii::$app->session->setFlash('error', 'Silakan masuk terlebih dahulu untuk mengirim tiket Customer Service.');
                return $this->redirect(['/site/login']);
            }
            if ($PasienBackend === null) {
                Yii::$app->session->setFlash('error', 'Lengkapi profil PasienBackend (NIK) terlebih dahulu sebelum mengirim tiket.');
                return $this->redirect(['/portal/profil']);
            }

            if ($model->load($this->request->post())) {
                $tiket = $model->kirim($PasienBackend, (int) Yii::$app->user->id);
                if ($tiket !== null) {
                    Yii::$app->session->setFlash(
                        'success',
                        'Pesan Anda telah diterima tim Customer Service Y.A.I KLINIK (' . $tiket->kode_tiket . ').'
                    );
                    return $this->redirect(['index2']);
                }
            }
        }

        $tickets = $PasienBackend !== null
            ? TiketCs::find()
                ->where(['nik' => $PasienBackend->nik])
                ->with('pesan.user')
                ->orderBy(['dibuat_pada' => SORT_DESC])
                ->all()
            : [];

        return $this->render('index2', [
            'model' => $model,
            'PasienBackend' => $PasienBackend,
            'tickets' => $tickets,
            'faqs' => $this->getFaqs(),
        ]);
    }

    /**
     * Menampilkan detail percakapan satu tiket CS milik PasienBackend.
     */
    public function actionView(int $id): string
    {
        $ticket = $this->findOwnedTicket($id);

        return $this->render('view', [
            'model' => $ticket,
        ]);
    }

    /**
     * Menambahkan pesan lanjutan dari PasienBackend ke tiket CS miliknya.
     */
    public function actionBalas(int $id): Response
    {
        $ticket = $this->findOwnedTicket($id);
        $reply = trim((string) $this->request->post('pesan', ''));

        if ($reply === '') {
            Yii::$app->session->setFlash('error', 'Isi pesan terlebih dahulu.');
            return $this->redirect(['view', 'id' => $ticket->id_tiket]);
        }

        $message = new PesanCustomerService([
            'id_tiket' => $ticket->id_tiket,
            'id_pengguna' => (int) Yii::$app->user->id,
            'pesan' => $reply,
        ]);

        if ($message->save()) {
            Yii::$app->session->setFlash('success', 'Pesan balasan berhasil dikirim.');
        } else {
            Yii::$app->session->setFlash('error', 'Gagal menyimpan pesan balasan.');
        }

        return $this->redirect(['view', 'id' => $ticket->id_tiket]);
    }

    private function findOwnedTicket(int $id): TiketCs
    {
        $ticket = TiketCs::find()
            ->with('pesan.user')
            ->where(['id_tiket' => $id])
            ->one();

        if ($ticket === null) {
            throw new NotFoundHttpException('Tiket Customer Service tidak ditemukan.');
        }

        $PasienBackend = Pasien::findOne(['id_user' => Yii::$app->user->id]);
        if ($PasienBackend === null || (int) $ticket->nik !== (int) $PasienBackend->nik) {
            throw new ForbiddenHttpException('Akses ditolak: Anda tidak berhak melihat tiket PasienBackend lain.');
        }

        return $ticket;
    }

    /**
     * @return array<int, array{q: string, a: string}>
     */
    private function getFaqs(): array
    {
        return [
            [
                'q' => 'Bagaimana cara melakukan reservasi jadwal dokter secara online?',
                'a' => 'Masuk atau daftar akun PasienBackend, buka menu Jadwal dan Dokter, pilih dokter dan tanggal, pilih slot jam yang masih tersedia, lalu isi keluhan. Anda langsung mendapatkan kode booking dan nomor antrean.',
            ],
            [
                'q' => 'Apa yang harus dilakukan jika jam praktik yang diinginkan sudah penuh?',
                'a' => 'Sistem secara otomatis menolak pendaftaran pada slot yang kuotanya sudah penuh agar PasienBackend tidak menunggu lama. Anda dapat memilih slot jam lain pada hari yang sama atau hari berikutnya.',
            ],
            [
                'q' => 'Apakah saya bisa mengubah atau membatalkan reservasi yang sudah dibuat?',
                'a' => 'Bisa. Masuk ke menu Portal -> Antrean dan Reservasi, pilih tiket reservasi berstatus Terjadwal atau Menunggu, lalu klik Ubah Jadwal atau Batalkan.',
            ],
            [
                'q' => 'Berapa menit sebelum jadwal saya harus tiba di Y.A.I KLINIK?',
                'a' => 'Kami menyarankan tiba 10–15 menit sebelum slot jam praktik untuk proses check-in oleh petugas pendaftaran sehingga status antrean berubah menjadi Menunggu.',
            ],
        ];
    }
}
