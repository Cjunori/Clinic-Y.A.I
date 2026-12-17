<?php

declare(strict_types=1);

namespace adminfrontend\tests\Functional;

use adminfrontend\tests\Support\FunctionalTester;

final class AboutCest
{
    public function checkAbout(FunctionalTester $I): void
    {
        $I->amOnRoute('site/about');
        $I->see('About', 'h1');
    }
}
