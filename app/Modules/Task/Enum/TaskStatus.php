<?php

declare(strict_types=1);

namespace Modules\Task\Enum;

enum TaskStatus: string
{
    case new = 'new';
    case inProgress = 'in_progress';
    case completed = 'completed';
    case cancelled = 'cancelled';
}