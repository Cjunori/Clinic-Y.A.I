<?php

namespace petugasfrontend\models;

use Yii;
use yii\base\Model;
use common\models\User;

class PasienForm extends Model
{
    public $username;
    public $email;
    public $password;

    public function rules()
    {
        return [
            ['username', 'trim'],
            ['username', 'required', 'message' => 'Username pasien wajib diisi.'],
            ['username', 'unique', 'targetClass' => '\common\models\User', 'message' => 'Username ini sudah terdaftar.'],
            ['username', 'string', 'min' => 2, 'max' => 255],

            ['email', 'trim'],
            ['email', 'required', 'message' => 'Email pasien wajib diisi.'],
            ['email', 'email', 'message' => 'Format email tidak valid.'],
            ['email', 'string', 'max' => 255],
            ['email', 'unique', 'targetClass' => '\common\models\User', 'message' => 'Email ini sudah digunakan.'],

            ['password', 'required', 'message' => 'Password wajib diisi.'],
            ['password', 'string', 'min' => 6, 'message' => 'Password minimal 6 karakter.'],
        ];
    }

    public function simpanPasien()
    {
        if (!$this->validate()) {
            return false;
        }

        $user = new User();
        $user->username = $this->username;
        $user->email = $this->email;
        $user->setPassword($this->password);
        $user->generateAuthKey();
        $user->status = User::STATUS_ACTIVE;

        // Sesuaikan nama kolom role dengan yang ada di common\models\User (misal: role = 'pasien' atau ROLE_PASIEN)
        if ($user->hasAttribute('role')) {
            $user->role = defined('common\models\User::ROLE_PASIEN') ? User::ROLE_PASIEN : 'pasien';
        }

        return $user->save();
    }
}