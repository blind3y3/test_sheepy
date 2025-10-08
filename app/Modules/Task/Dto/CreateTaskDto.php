<?php

declare(strict_types=1);

namespace Modules\Task\Dto;

readonly class CreateTaskDto
{
    public function __construct(
        private string $title,
        private string $priority,
        private ?string $description,
        private ?int $userId,
    ) {
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getPriority(): string
    {
        return $this->priority;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getUserId(): ?int
    {
        return $this->userId;
    }
}