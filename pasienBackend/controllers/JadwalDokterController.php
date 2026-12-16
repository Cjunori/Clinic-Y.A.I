<?php

declare(strict_types=1);

namespace pasienBackend\controllers;

use common\models\Dokter;
use common\models\JadwalDokter;
use common\models\Layanan;
use common\models\Pasien;
use pasienBackend\models\ReservasiForm;
use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

/**
 * JadwalDokterController menampilkan jadwal praktik dokter dan pembuatan reservasi pasien.
 */
class JadwalDokterController extends Controller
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
                        'actions' => ['index', 'index2', 'view'],
                        'allow' => true,
                    ],
                    [
                        'actions' => ['reservasi'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];
    }

    /**
     * Mengarahkan rute default ke daftar jadwal dan dokter.
     */
    public function actionIndex(): Response
    {
        return $this->redirect(['index2']);
    }

    /**
     * Menampilkan daftar dokter dan slot jadwal praktik yang tersedia.
     */
    public function actionIndex2(?string $tanggal = null, ?string $dokter_id = null, ?string $layanan_id = null): string
    {
        $selectedTanggal = $this->normalizeOptionalDate($tanggal);

        $query = JadwalDokter::find()
            ->alias('jd')
            ->joinWith(['dokter.user', 'layanan.poli'])
            ->where(['jd.aktif' => 1])
            ->orderBy(['jd.tanggal' => SORT_ASC, 'jd.jam_mulai' => SORT_ASC]);

        if ($selectedTanggal !== '') {
            $query->andWhere(['jd.tanggal' => $selectedTanggal]);
        } else {
            $query->andWhere(['>=', 'jd.tanggal', date('Y-m-d')]);
        }

        if ($dokter_id !== null && $dokter_id !== '') {
            $query->andWhere(['jd.id_dokter' => (int) $dokter_id]);
        }

        if ($layanan_id !== null && $layanan_id !== '') {
            $query->andWhere(['jd.id_layanan' => (int) $layanan_id]);
        }

        $dokterList = Dokter::find()
            ->joinWith('user')
            ->orderBy(['user.username' => SORT_ASC])
            ->all();

        $layananList = Layanan::find()
            ->alias('l')
            ->joinWith('poli')
            ->where(['l.aktif' => 1])
            ->orderBy(['poli.nama_poli' => SORT_ASC, 'l.nama_layanan' => SORT_ASC])
            ->all();

        return $this->render('index2', [
            'data' => $query->all(),
            'dokterList' => $dokterList,
            'layananList' => $layananList,
            'tanggal' => $selectedTanggal,
            'selectedDokterId' => $dokter_id ?? '',
            'selectedLayananId' => $layanan_id ?? '',
        ]);
    }

    /**
     * Menampilkan detail satu slot jadwal dokter.
     */
    public function actionView(int $id): string
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Form konfirmasi reservasi janji temu oleh pasien.
     */
    public function actionReservasi(int $id): string|Response
    {
        $jadwal = $this->findModel($id);
        if ((int) $jadwal->aktif !== 1) {
            Yii::$app->session->setFlash('error', 'Jadwal dokter ini sedang tidak aktif.');
            return $this->redirect(['index2']);
        }

        if ($jadwal->tanggal < date('Y-m-d')) {
            Yii::$app->session->setFlash('error', 'Slot jadwal yang dipilih sudah lewat.');
            return $this->redirect(['index2']);
        }

        if ($jadwal->getSisaKuota() <= 0) {
            Yii::$app->session->setFlash('error', 'Jam yang dipilih sudah penuh. Silakan pilih jam lain.');
            return $this->redirect(['index2', 'tanggal' => $jadwal->tanggal]);
        }

        $pasien = Pasien::findOne(['id_user' => Yii::$app->user->id]);
        if ($pasien === null) {
            Yii::$app->session->setFlash('error', 'Lengkapi profil pasien (NIK) terlebih dahulu sebelum membuat reservasi.');
            return $this->redirect(['/portal/profil']);
        }

        $jadwalList = JadwalDokter::find()
            ->with(['dokter.user', 'layanan.poli'])
            ->where(['aktif' => 1])
            ->andWhere(['>=', 'tanggal', date('Y-m-d')])
            ->orderBy(['tanggal' => SORT_ASC, 'jam_mulai' => SORT_ASC])
            ->all();

        $model = new ReservasiForm();
        $model->id_jadwal = (int) $jadwal->id_jadwal;
        $model->tanggal = (string) $jadwal->tanggal;
        $model->layanan = (string) ($jadwal->layanan->nama_layanan ?? '');

        if ($this->request->isPost && $model->load($this->request->post())) {
            if ((int) $model->id_jadwal <= 0) {
                $model->id_jadwal = (int) $jadwal->id_jadwal;
            }
            $reservasi = $model->simpan($pasien);
            if ($reservasi !== null) {
                Yii::$app->session->setFlash(
                    'success',
                    'Reservasi berhasil disimpan dengan kode ' . $reservasi->kode_antrian
                    . ' dan nomor antrean ' . $reservasi->getNomorAntreanFormatted() . '.'
                );
                return $this->redirect(['/portal/view', 'id' => $reservasi->id_reservasi]);
            }
        }

        return $this->render('reservasi', [
            'jadwal' => $jadwal,
            'jadwalList' => $jadwalList,
            'pasien' => $pasien,
            'model' => $model,
        ]);
    }

    protected function findModel(int $id): JadwalDokter
    {
        $model = JadwalDokter::find()
            ->with(['dokter.user', 'layanan.poli'])
            ->where(['id_jadwal' => $id])
            ->one();

        if ($model === null) {
            throw new NotFoundHttpException('Jadwal dokter tidak ditemukan.');
        }

        return $model;
    }

    private function normalizeOptionalDate(?string $tanggal): string
    {
        if ($tanggal === null || trim($tanggal) === '') {
            return '';
        }

        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
            return '';
        }

        $date = \DateTimeImmutable::createFromFormat('!Y-m-d', $tanggal);
        return $date !== false && $date->format('Y-m-d') === $tanggal ? $tanggal : '';
    }
}
