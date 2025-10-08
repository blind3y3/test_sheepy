<?php

declare(strict_types=1);

namespace Modules\TaskComment\Service;

use App\Models\User;
use Modules\Task\Model\Task;
use Modules\TaskComment\Model\TaskComment;

class TaskCommentService
{
    public function prepareComment(Task $task, User $user, string $text): TaskComment
    {
        $comment = new TaskComment();

        $comment->fill([
            'task_id'    => $task->id,
            'user_id'    => $user->id,
            'comment'    => $text,
            'created_at' => now(),
        ]);

        return $comment;
    }
}