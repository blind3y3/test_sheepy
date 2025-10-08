<?php

namespace Modules\Task\Enum;

enum TaskPriority: string
{
    case high = 'high';
    case normal = 'normal';
    case low = 'low';
}
