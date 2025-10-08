<?php

declare(strict_types=1);

namespace Modules\TaskComment\FormRequest;

readonly class AddCommentDto
{
    public function __construct(
        private string $comment,
        private int $userId,
    ) {
    }

    public function getComment(): string
    {
        return $this->comment;
    }

    public function getUserId(): int
    {
        return $this->userId;
    }
}