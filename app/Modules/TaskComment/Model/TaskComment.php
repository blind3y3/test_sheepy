<?php

declare(strict_types=1);

namespace Modules\TaskComment\Model;

use Illuminate\Database\Eloquent\Model;

/**
 * @method static create(array $array)
 */
class TaskComment extends Model
{
    protected $table = 'task_comments';
    public $timestamps = false;
    protected $guarded = [];
}