<?php

declare(strict_types=1);

namespace Modules\Task\Service;

use Illuminate\Pagination\LengthAwarePaginator;
use Modules\Task\Dto\ChangeTaskStatusDto;
use Modules\Task\Dto\CreateTaskDto;
use Modules\Task\Dto\GetTaskListDto;
use Modules\Task\Enum\TaskPriority;
use Modules\Task\Enum\TaskStatus;
use Modules\Task\Exception\IncorrectTaskStatusException;
use Modules\Task\Exception\TaskNotFoundException;
use Modules\Task\Model\Task;
use Modules\Task\Repository\TaskRepository;
use Modules\TaskComment\FormRequest\AddCommentDto;
use Modules\TaskComment\Model\TaskComment;
use Modules\TaskComment\Service\TaskCommentService;
use Modules\TaskNotification\Enum\NotificationType;
use Modules\TaskNotification\Job\SendTaskNotificationJob;
use Modules\User\Exception\ManagerNotFoundException;
use Modules\User\Service\UserService;

readonly class TaskService
{
    public function __construct(
        private TaskRepository $taskRepository,
        private UserService $userService,
        private TaskCommentService $commentService,
    ) {
    }

    public function getList(GetTaskListDto $dto): LengthAwarePaginator
    {
        return $this->taskRepository->getList($dto);
    }

    /**
     * @throws TaskNotFoundException
     */
    public function getByIdWithRelation(int $id): Task
    {
        return $this->taskRepository->getByIdWithRelation($id) ?? throw new TaskNotFoundException();
    }

    /**
     * @throws ManagerNotFoundException
     */
    public function create(CreateTaskDto $dto): Task
    {
        $task = new Task();
        $this->fillByCreateTaskDto($task, $dto);
        $this->taskRepository->save($task);

        if ($task->isHighPriority()) {
            dispatch(new SendTaskNotificationJob($task->id, NotificationType::taskAssigned->value));
        }

        return $task;
    }

    /**
     * @throws TaskNotFoundException
     */
    public function changeStatus(int $taskId, ChangeTaskStatusDto $dto): Task
    {
        $task = $this->taskRepository->getById($taskId) ?? throw new TaskNotFoundException();

        $task->status = $dto->getStatus();

        if ($task->status === TaskStatus::completed->value) {
            $user = $this->userService->getById($dto->getUserId());
            $comment = $this->commentService->prepareComment($task, $user, "Task completed by $user->name");
            $task->comments()->save($comment);
        }

        $this->taskRepository->save($task);

        dispatch(new SendTaskNotificationJob($task->id, NotificationType::statusChanged->value));

        return $task;
    }

    /**
     * @throws IncorrectTaskStatusException
     * @throws TaskNotFoundException
     */
    public function addComment(int $taskId, AddCommentDto $dto): TaskComment
    {
        $task = $this->taskRepository->getById($taskId) ?? throw new TaskNotFoundException();
        $this->checkCancelled($task);
        $user = $this->userService->getById($dto->getUserId());
        $comment = $this->commentService->prepareComment($task, $user, $dto->getComment());
        $task->comments()->save($comment);

        return $comment;
    }


    /**
     * @throws ManagerNotFoundException
     */
    private function fillByCreateTaskDto(Task $task, CreateTaskDto $dto): void
    {
        $task->title = $dto->getTitle();
        $task->priority = $dto->getPriority();
        $task->description = $dto->getDescription();
        $task->user_id = $dto->getUserId() ?? $this->userService->tryGetFirstManager()?->id;
        $task->status = TaskStatus::new->value;

        if ($task->priority === TaskPriority::high->value) {
            $task->status = TaskStatus::inProgress->value;
        }
    }

    /**
     * @throws IncorrectTaskStatusException
     */
    private function checkCancelled(Task $task): void
    {
        if ($task->isCancelledStatus()) {
            throw new IncorrectTaskStatusException();
        }
    }
}