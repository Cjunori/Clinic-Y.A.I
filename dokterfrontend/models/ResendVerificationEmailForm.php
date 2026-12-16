<?php

declare(strict_types=1);

namespace frontend\models;

use common\models\User;
use yii\base\Model;

class ResendVerificationEmailForm extends Model
{
    public string $email = '';
    /**
     * {@inheritdoc}
     */
    public function rules(): array
    {
        return [
            ['email', 'trim'],
            ['email', 'required'],
            ['email', 'email'],
            ['email', 'exist',
                'targetClass' => User::class,
                'filter' => ['status' => User::STATUS_INACTIVE],
                'message' => 'There is no user with this email address.',
            ],
        ];
    }

    /**
     * Validates that an inactive user exists without sending an email.
     *
     * @param string $supportEmail the support email address.
     * @param string $appName the application name.
     *
     * @return bool whether an inactive user was found.
     */
    public function sendEmail(string $supportEmail = '', string $appName = ''): bool
    {
        $user = User::findOne([
            'email' => $this->email,
            'status' => User::STATUS_INACTIVE,
        ]);

        return $user !== null;
    }
}
