<?php

declare(strict_types=1);

namespace Modules\Task\FormRequest;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Task\Dto\CreateTaskDto;
use Modules\Task\Enum\TaskPriority;

/**
 * @property string $title
 * @property string $priority
 * @property ?string $description
 * @property ?string $user_id
 */
class CreateTaskRequest extends FormRequest
{
    public function rules(): array
    {
//        return [
//            'title'       => 'required|string|max:255',
//            'description' => 'nullable|string',
//            'user_id'     => 'nullable|integer|exists:users,id',
//            'priority'    => 'nullable',
//        ];
    }

    protected function passedValidation(): void
    {
//        $this->replace([
//            'title'       => $this->title,
//            'description' => $this->description,
//            'user_id'     => $this->user_id !== null ? (int)$this->user_id : null,
//            'priority'    => $this->priority ?? TaskPriority::normal->value,
//        ]);
    }

    public function toDto(): CreateTaskDto
    {
        dd($this->toArray());
        $this->validate([
            'priority' => [Rule::enum(TaskPriority::class)],
        ]);
        $this->validated();
        $data = $this->toArray();

        return new CreateTaskDto(
            $data['title'],
            $data['priority'],
            $data['description'],
            $data['user_id'],
        );
    }
}