<?php

declare(strict_types=1);

namespace common\models;

use Yii;
use yii\base\Model;

/**
 * LoginForm untuk Portal Admin Klinik Y.A.I KLINIK.
 */
class LoginForm extends Model
{
    public string $email = '';
    public string $password = '';
    public bool $rememberMe = true;

    private ?Pengguna $_user = null;

    /**
     * {@inheritdoc}
     */
    public function rules(): array
    {
        return [
            [['email', 'password'], 'required', 'message' => '{attribute} wajib diisi.'],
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
            'email' => 'Email',
            'password' => 'Kata Sandi',
            'rememberMe' => 'Ingat Saya',
        ];
    }

    /**
     * Memvalidasi kata sandi dan hak akses Admin Klinik.
     */
    public function validatePassword(string $attribute, ?array $params): void
    {
        if (!$this->hasErrors()) {
            $user = $this->getUser();

            if (!$user || !$user->validatePassword($this->password)) {
                $this->addError($attribute, 'Email atau kata sandi salah. Silakan periksa kembali.');
            }
        }
    }

    /**
     * Melakukan login pengguna Admin Klinik.
     */
    public function login(): bool
    {
        if ($this->validate()) {
            return Yii::$app->user->login($this->getUser(), $this->rememberMe ? 3600 * 24 * 30 : 0);
        }

        return false;
    }

    /**
     * Mengambil akun pengguna Admin Klinik berdasarkan [[email]].
     */
    protected function getUser(): ?Pengguna
    {
        if ($this->_user === null) {
            $this->_user = Pengguna::findByEmail($this->email, Pengguna::ROLE_ADMIN);
        }

        return $this->_user;
    }
}
