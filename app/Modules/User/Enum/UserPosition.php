<?php

declare(strict_types=1);

namespace Modules\User\Enum;

enum UserPosition
{
    case manager;
    case developer;
    case tester;
}
