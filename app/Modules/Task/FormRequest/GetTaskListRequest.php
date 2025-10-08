<?php

declare(strict_types=1);

namespace Modules\Task\FormRequest;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Task\Dto\GetTaskListDto;

/**
 * @property string $perPage
 * @property string $currentPage
 * @property ?string $status
 * @property ?string $priority
 * @property ?string $user_id
 */
class GetTaskListRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'perPage'     => 'integer|nullable',
            'currentPage' => 'integer|min:1|nullable',
            'status'      => 'string|nullable',
            'priority'    => 'string|nullable',
            'user_id'     => 'integer|nullable|exists:users,id',
        ];
    }

    protected function passedValidation(): void
    {
        $this->replace([
            'perPage'     => $this->perPage !== null ? (int)$this->perPage : 20,
            'currentPage' => $this->currentPage !== null ? (int)$this->currentPage : 1,
            'status'      => $this->status,
            'priority'    => $this->priority,
            'user_id'     => $this->user_id !== null ? (int)$this->user_id : null,
        ]);
    }

    public function toDto(): GetTaskListDto
    {
        $this->validated();
        $data = $this->toArray();

        return new GetTaskListDto(
            $data['perPage'],
            $data['currentPage'],
            $data['status'] ?? null,
            $data['priority'] ?? null,
            $data['user_id'] ?? null,
        );
    }
}