<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Modules\Task\Enum\TaskStatus;
use Modules\Task\Model\Task;
use Modules\TaskComment\Model\TaskComment;
use Modules\TaskNotification\Enum\NotificationType;
use Modules\TaskNotification\Job\SendTaskNotificationJob;

class CheckOverdueTasks extends Command
{
    protected $signature = 'tasks:check-overdue {--dry-run}';
    protected $description = 'Check overdue tasks';

    public function handle(): void
    {
        $tasks = Task::query()->where('status', TaskStatus::inProgress->value)
            ->where('created_at', '<', now()->subDays(7))
            ->get();

        if ($this->option('dry-run')) {
            $this->info("Found {$tasks->count()} overdue tasks");

            return;
        }

        $count = 0;
        /** @var Task[] $tasks */
        foreach ($tasks as $task) {
            TaskComment::create([
                'task_id'    => $task->id,
                'user_id'    => $task->user_id,
                'comment'    => "Task is overdue! Created $task->created_at",
                'created_at' => now(),
            ]);

            dispatch(new SendTaskNotificationJob($task->id, NotificationType::overdue->value));
            $count++;
        }

        $this->info("Processed $count overdue tasks");
    }
}
