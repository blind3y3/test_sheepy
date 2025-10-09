<?php

declare(strict_types=1);

namespace Modules\TaskNotification\Job;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Modules\Task\Model\Task;
use Modules\TaskNotification\Enum\NotificationType;
use Modules\TaskNotification\Model\TaskNotification;
use Modules\User\Enum\UserPosition;

class SendTaskNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public int $taskId,
        public NotificationType $type
    ) {
    }

    public function handle(): void
    {
        $task = Task::query()->where('id', $this->taskId)->first();
        $managers = User::query()->where('position', UserPosition::manager->name)->get();

        /** @var User[] $managers */
        foreach ($managers as $manager) {
            TaskNotification::create([
                'user_id'    => $manager->id,
                'task_id'    => $this->taskId,
                'message'    => "Task {$this->type->value}: $task->title",
                'created_at' => now(),
            ]);
        }

        Log::info("[QUEUE]Notification sent for task $this->taskId, type: {$this->type->value}");
    }
}