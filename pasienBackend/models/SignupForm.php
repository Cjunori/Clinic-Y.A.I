<?php

declare(strict_types=1);

namespace PasienBackend\models;

use common\models\Pasien;
use common\models\User;
use Yii;
use yii\base\Model;

/**
 * Form pendaftaran akun PasienBackend baru Y.A.I KLINIK.
 */
class SignupForm extends Model
{
    public string $username = '';
    public string $email = '';
    public string $nik = '';
    public string $no_telp = '';
    public string $tgl_lahir = '';
    public string $alamat = '';
    public string $password = '';
    public string $password_repeat = '';

    /**
     * {@inheritdoc}
     */
    public function rules(): array
    {
        return [
            [['username', 'email', 'nik', 'password', 'password_repeat'], 'required', 'message' => '{attribute} wajib diisi.'],
            [['username', 'email', 'alamat'], 'trim'],
            ['username', 'string', 'min' => 2, 'max' => 255],
            ['username', 'unique', 'targetClass' => User::class, 'targetAttribute' => 'username', 'message' => 'Nama pengguna sudah terdaftar.'],
            ['email', 'email', 'message' => 'Format alamat email tidak valid.'],
            ['email', 'string', 'max' => 255],
            ['email', 'unique', 'targetClass' => User::class, 'message' => 'Email sudah terdaftar. Silakan masuk menggunakan akun Anda.'],
            ['nik', 'filter', 'filter' => static fn ($v): string => preg_replace('/\D+/', '', (string) $v) ?? ''],
            ['nik', 'integer', 'min' => 1, 'max' => 2147483647, 'message' => 'NIK / ID Pasien harus berupa angka (1 - 2147483647).'],
            ['nik', 'unique', 'targetClass' => Pasien::class, 'targetAttribute' => 'nik', 'message' => 'NIK sudah terdaftar.'],
            ['no_telp', 'filter', 'filter' => static fn ($v): string => preg_replace('/\D+/', '', (string) $v) ?? ''],
            ['no_telp', 'integer', 'min' => 0, 'max' => 2147483647, 'message' => 'Nomor telepon maksimal 9 digit angka.'],
            ['tgl_lahir', 'date', 'format' => 'php:Y-m-d'],
            ['alamat', 'string', 'max' => 32],
            [['no_telp', 'tgl_lahir', 'alamat'], 'default', 'value' => ''],
            ['password', 'string', 'min' => 6, 'tooShort' => 'Kata sandi minimal 6 karakter.'],
            ['password_repeat', 'compare', 'compareAttribute' => 'password', 'message' => 'Konfirmasi kata sandi tidak cocok.'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
    {
        return [
            'username' => 'Nama Lengkap',
            'email' => 'Alamat Email',
            'nik' => 'NIK / ID Pasien',
            'no_telp' => 'Nomor Telepon',
            'tgl_lahir' => 'Tanggal Lahir',
            'alamat' => 'Alamat Singkat',
            'password' => 'Kata Sandi',
            'password_repeat' => 'Ulangi Kata Sandi',
        ];
    }

    /**
     * Mendaftarkan akun User (role PasienBackend) beserta profil Pasien.
     */
    public function signup(): ?User
    {
        if (!$this->validate()) {
            return null;
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            $user = new User();
            $user->username = $this->username;
            $user->email = strtolower($this->email);
            $user->role = User::ROLE_PASIEN;
            $user->status = 10;
            $user->auth_key = Yii::$app->security->generateRandomString();
            $user->setPassword($this->password);
            $user->created_at = time();
            $user->updated_at = time();

            if (!$user->save()) {
                $this->addErrors($user->getErrors());
                $transaction->rollBack();
                return null;
            }

            $PasienBackend = new Pasien();
            $PasienBackend->nik = (int) $this->nik;
            $PasienBackend->id_user = $user->id;
            $PasienBackend->alamat = $this->alamat !== '' ? $this->alamat : null;
            $PasienBackend->tgl_lahir = $this->tgl_lahir !== '' ? $this->tgl_lahir : null;
            $PasienBackend->no_telp = $this->no_telp !== '' ? (int) $this->no_telp : null;

            if (!$PasienBackend->save()) {
                $this->addErrors($PasienBackend->getErrors());
                $transaction->rollBack();
                return null;
            }

            $transaction->commit();
            return $user;
        } catch (\Throwable $e) {
            $transaction->rollBack();
            Yii::error($e, __METHOD__);
            $this->addError('email', 'Gagal menyimpan pendaftaran PasienBackend.');
            return null;
        }
    }
}
