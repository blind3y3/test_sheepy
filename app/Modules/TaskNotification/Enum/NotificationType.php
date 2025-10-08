<?php

declare(strict_types=1);

namespace Modules\TaskNotification\Enum;

enum NotificationType: string
{
    case statusChanged = 'status_changed';
    case taskAssigned = 'task_assigned';
    case overdue = 'overdue';
}