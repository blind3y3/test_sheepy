<?php

declare(strict_types=1);

namespace Modules\Task\Repository;

use Illuminate\Pagination\LengthAwarePaginator;
use Modules\Task\Dto\GetTaskListDto;
use Modules\Task\Model\Task;

class TaskRepository
{
    public function save(Task $task): void
    {
        $task->save();
        $task->fresh();
    }

    public function getById(int $id): ?Task
    {
        return Task::query()->where('id', $id)->first();
    }

    public function getByIdWithRelation(int $id): ?Task
    {
        return Task::with('user')
            ->with('comments', fn($query) => $query->orderByDesc('created_at'))
            ->where('id', $id)
            ->orderByDesc('created_at')
            ->first();
    }

    public function getList(GetTaskListDto $dto): LengthAwarePaginator
    {
        $query = Task::with('user')
            ->with('comments', fn($query) => $query->orderByDesc('created_at'))
            ->orderByDesc('created_at');

        if (null !== $dto->getStatus()) {
            $query->where('status', $dto->getStatus());
        }

        if (null !== $dto->getPriority()) {
            $query->where('priority', $dto->getPriority());
        }

        if (null !== $dto->getUserId()) {
            $query->where('user_id', $dto->getUserId());
        }

//        dd($query->toSql());

        return $query->paginate(perPage: $dto->getPerPage(), page: $dto->getCurrentPage());
    }
}