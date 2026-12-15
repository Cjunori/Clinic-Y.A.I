<?php

namespace petugasfrontend\models;

use yii\base\Model;
use yii\mail\MailerInterface;

class ContactForm extends Model
{
    public $name;
    public $email;
    public $subject;
    public $body;
    public $verifyCode;

    public function rules()
    {
        return [
            [['name', 'email', 'subject', 'body'], 'required'],
            ['email', 'email'],
            ['verifyCode', 'captcha', 'captchaAction' => 'site/captcha'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'name' => 'Nama Lengkap',
            'email' => 'Email',
            'subject' => 'Subjek',
            'body' => 'Pesan',
            'verifyCode' => 'Kode Verifikasi',
        ];
    }

    public function sendEmail(MailerInterface $mailer, string $adminEmail, string $senderEmail, string $senderName): bool
    {
        return $mailer->compose()
            ->setTo($adminEmail)
            ->setFrom([$senderEmail => $senderName])
            ->setReplyTo([$this->email => $this->name])
            ->setSubject($this->subject)
            ->setTextBody($this->body)
            ->send();
    }
}
</div>
