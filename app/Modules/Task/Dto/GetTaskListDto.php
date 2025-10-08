<?php

declare(strict_types=1);

namespace Modules\Task\Dto;

readonly class GetTaskListDto
{
    public function __construct(
        private int $perPage,
        private int $currentPage,
        private ?string $status = null,
        private ?string $priority = null,
        private ?int $userId = null,
    ) {
    }

    public function getPerPage(): int
    {
        return $this->perPage;
    }

    public function getCurrentPage(): int
    {
        return $this->currentPage;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function getPriority(): ?string
    {
        return $this->priority;
    }

    public function getUserId(): ?int
    {
        return $this->userId;
    }
}