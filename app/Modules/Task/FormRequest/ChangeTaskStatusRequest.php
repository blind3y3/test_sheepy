<?php

declare(strict_types=1);

namespace Modules\Task\FormRequest;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Task\Dto\ChangeTaskStatusDto;
use Modules\Task\Enum\TaskStatus;

/**
 * @property string $status
 * @property string $user_id
 */
class ChangeTaskStatusRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'status'  => 'required',
            'user_id' => 'required|integer|exists:users,id',
        ];
    }

    protected function passedValidation(): void
    {
        $this->replace([
            'status'  => $this->status,
            'user_id' => (int)$this->user_id,
        ]);
    }

    public function toDto(): ChangeTaskStatusDto
    {
        $this->validate([
            'status' => Rule::enum(TaskStatus::class),
        ]);
        $this->validated();
        $data = $this->toArray();

        return new ChangeTaskStatusDto(
            $data['status'],
            $data['user_id'],
        );
    }
}