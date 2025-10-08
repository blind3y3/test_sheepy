<?php

declare(strict_types=1);

namespace Modules\Task\Exception;

use Exception;
use Throwable;

class TaskNotFoundException extends Exception
{
    public function __construct(?Throwable $previous = null)
    {
        parent::__construct("Task not found", 404, $previous);
    }
}