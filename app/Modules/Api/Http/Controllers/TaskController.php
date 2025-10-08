<?php

declare(strict_types=1);

namespace Modules\Api\Http\Controllers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Task\Exception\IncorrectTaskStatusException;
use Modules\Task\Exception\TaskNotFoundException;
use Modules\Task\FormRequest\ChangeTaskStatusRequest;
use Modules\Task\FormRequest\CreateTaskRequest;
use Modules\Task\FormRequest\GetTaskListRequest;
use Modules\Task\Resource\TaskDetailedResource;
use Modules\Task\Resource\TaskResource;
use Modules\Task\Service\TaskService;
use Modules\TaskComment\FormRequest\AddCommentRequest;
use Modules\TaskComment\Resource\TaskCommentResource;
use Modules\User\Exception\ManagerNotFoundException;


readonly class TaskController
{
    public function __construct(
        private TaskService $taskService,
    ) {
    }

    public function actionList(GetTaskListRequest $request): JsonResource
    {
        $tasks = $this->taskService->getList($request->toDto());

        return TaskResource::collection($tasks);
    }

    /**
     * @throws ManagerNotFoundException
     */
    public function actionCreate(CreateTaskRequest $request): JsonResource
    {
        $dto = $request->toDto();
        $task = $this->taskService->create($dto);

        return TaskResource::make($task);
    }

    /**
     * @throws TaskNotFoundException
     */
    public function actionChangeStatus(int $id, ChangeTaskStatusRequest $request): JsonResource
    {
        $dto = $request->toDto();
        $task = $this->taskService->changeStatus($id, $dto);

        return TaskResource::make($task);
    }

    /**
     * @throws IncorrectTaskStatusException|TaskNotFoundException
     */
    public function actionAddComment(int $id, AddCommentRequest $request): JsonResource
    {
        $dto = $request->toDto();
        $comment = $this->taskService->addComment($id, $dto);
        return TaskCommentResource::make($comment);
    }

    /**
     * @throws TaskNotFoundException
     */
    public function actionView(int $id)
    {
        $task = $this->taskService->getByIdWithRelation($id);
        return TaskDetailedResource::make($task);
    }
}