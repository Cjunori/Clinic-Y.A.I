<?php

declare(strict_types=1);

namespace frontend\tests\Unit\Models;

use Codeception\Test\Unit;
use frontend\models\ContactForm;
use frontend\tests\Support\UnitTester;

final class ContactFormTest extends Unit
{
    protected UnitTester $tester;
    public function testSendEmail(): void
    {
        $model = new ContactForm();

        $model->attributes = [
            'name' => 'Tester',
            'email' => 'tester@example.com',
            'subject' => 'very important letter subject',
            'body' => 'body of current message',
        ];

        verify($model->sendEmail('admin@example.com', 'noreply@example.com', 'Test Sender'))
            ->notEmpty();
    }
}
