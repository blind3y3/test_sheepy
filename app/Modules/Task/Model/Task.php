<?php

declare(strict_types=1);

namespace Modules\Task\Model;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Task\Enum\TaskPriority;
use Modules\Task\Enum\TaskStatus;
use Modules\TaskComment\Model\TaskComment;

/**
 * @property int $id
 * @property string $title
 * @property string $description
 * @property int $user_id
 * @property string $status
 * @property string $priority
 * @property string $created_at
 * @property TaskComment[] $comments
 * @property User $user
 */
class Task extends Model
{
    protected $guarded = [];

    public function comments(): HasMany
    {
        return $this->HasMany(TaskComment::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isHighPriority(): bool
    {
        return $this->priority === TaskPriority::high->value;
    }

    public function isCancelledStatus(): bool
    {
        return $this->status === TaskStatus::cancelled->value;
    }
}