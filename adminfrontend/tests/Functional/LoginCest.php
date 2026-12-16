<?php

declare(strict_types=1);

namespace adminfrontend\tests\Functional;

use common\fixtures\UserFixture;
use Codeception\Actor as FunctionalTester;

final class LoginCest
{
    public function _fixtures(): array
    {
        return [
            'user' => [
                'class' => UserFixture::class,
                'dataFile' => codecept_data_dir() . 'login_data.php',
            ],
        ];
    }

    public function _before(FunctionalTester $I): void
    {
        $I->amOnRoute('site/login');
    }

    protected function formParams(string $login, string $password): array
    {
        return [
            'AdminLoginForm[email]' => $login,
            'AdminLoginForm[password]' => $password,
        ];
    }

    public function checkEmpty(FunctionalTester $I): void
    {
        $I->submitForm('#login-form', $this->formParams('', ''));
        $I->seeValidationError('Email wajib diisi.');
        $I->seeValidationError('Kata Sandi wajib diisi.');
    }

    public function checkWrongPassword(FunctionalTester $I): void
    {
        $I->submitForm('#login-form', $this->formParams('admin@example.com', 'wrong'));
        $I->seeValidationError('Email atau kata sandi salah. Silakan periksa kembali.');
    }

    public function checkInactiveAccount(FunctionalTester $I): void
    {
        $I->submitForm('#login-form', $this->formParams('test@mail.com', 'Test1234'));
        $I->seeValidationError('Email atau kata sandi salah. Silakan periksa kembali.');
    }

    public function checkValidLogin(FunctionalTester $I): void
    {
        $I->submitForm('#login-form', $this->formParams('sfriesen@jenkins.info', 'password_0'));
        $I->seeLink('Logout (erau)');
        $I->dontSeeLink('Login');
        $I->dontSeeLink('Signup');
    }
}
