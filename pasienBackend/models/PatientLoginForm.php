<?php

declare(strict_types=1);

namespace PasienBackend\models;

use common\models\User;
use Yii;
use yii\base\Model;

/**
 * Form login untuk Portal Pasien Y.A.I KLINIK.
 */
class PatientLoginForm extends Model
{
    public string $email = '';
    public string $password = '';
    public bool $rememberMe = true;

    private ?User $_user = null;

    /**
     * {@inheritdoc}
     */
    public function rules(): array
    {
        return [
            [['email', 'password'], 'required', 'message' => '{attribute} wajib diisi.'],
            ['email', 'trim'],
            ['email', 'email', 'message' => 'Format alamat email tidak valid.'],
            ['rememberMe', 'boolean'],
            ['password', 'validatePassword'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
    {
        return [
            'email' => 'Alamat Email',
            'password' => 'Kata Sandi',
            'rememberMe' => 'Ingat Saya',
        ];
    }

    /**
     * Memvalidasi kata sandi akun PasienBackend.
     */
    public function validatePassword(string $attribute): void
    {
        if (!$this->hasErrors()) {
            $user = $this->getUser();

            if ($user === null || !$user->validatePassword($this->password)) {
                $this->addError($attribute, 'Email atau kata sandi salah. Silakan periksa kembali.');
            }
        }
    }

    /**
     * Melakukan login user PasienBackend.
     */
    public function login(): bool
    {
        if ($this->validate()) {
            $user = $this->getUser();
            if ($user !== null) {
                return Yii::$app->user->login($user, $this->rememberMe ? 3600 * 24 * 30 : 0);
            }
        }

        return false;
    }

    /**
     * Mengambil akun PasienBackend berdasarkan [[email]].
     */
    protected function getUser(): ?User
    {
        if ($this->_user === null) {
            $this->_user = User::findByEmail($this->email, User::ROLE_PASIEN);
        }

        return $this->_user;
    }
}
