<?php

declare(strict_types=1);

namespace Modules\TaskNotification\Model;

use Illuminate\Database\Eloquent\Model;

/**
 * @method static create(array $array)
 */
class TaskNotification extends Model
{
    protected $table = 'task_notifications';
    public $timestamps = false;
    protected $guarded = [];
}