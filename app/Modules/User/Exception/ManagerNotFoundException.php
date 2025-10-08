<?php

declare(strict_types=1);

namespace Modules\User\Exception;

use Exception;
use Throwable;

class ManagerNotFoundException extends Exception
{
    public function __construct(?Throwable $previous = null)
    {
        parent::__construct('Manager not found', 404, $previous);
    }
}