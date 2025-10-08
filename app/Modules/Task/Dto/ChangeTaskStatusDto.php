<?php

declare(strict_types=1);

namespace Modules\Task\Dto;

readonly class ChangeTaskStatusDto
{
    public function __construct(
        private string $status,
        private int $userId,
    ) {
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getUserId(): int
    {
        return $this->userId;
    }
}