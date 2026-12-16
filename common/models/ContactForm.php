<?php

declare(strict_types=1);

namespace common\models;

use yii\base\Model;

class ContactForm extends Model
{
    public string $name = '';
    public string $email = '';
    public string $subject = '';
    public string $body = '';

    public function rules(): array
    {
        return [
            [['name', 'email', 'subject', 'body'], 'required', 'message' => '{attribute} wajib diisi.'],
            ['email', 'email', 'message' => 'Format email tidak valid.'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'name' => 'Nama Lengkap',
            'email' => 'Alamat Email',
            'subject' => 'Subjek',
            'body' => 'Pesan',
        ];
    }
}