<?php

declare(strict_types=1);

namespace Modules\Task\Exception;

use Exception;
use Throwable;

class IncorrectTaskStatusException extends Exception
{
    public function __construct(?Throwable $previous = null)
    {
        parent::__construct("Task status is incorrect", 422, $previous);
    }
}