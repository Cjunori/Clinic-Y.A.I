<?php

declare(strict_types=1);

namespace common\fixtures;

use common\adminKlinikModels\User;
use yii\test\ActiveFixture;

class UserFixture extends ActiveFixture
{
    public $modelClass = User::class;
}
