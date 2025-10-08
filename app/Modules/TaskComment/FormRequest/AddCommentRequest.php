<?php

declare(strict_types=1);

namespace Modules\TaskComment\FormRequest;

use Illuminate\Foundation\Http\FormRequest;

/**
 * @property string $comment
 * @property string $user_id
 */
class AddCommentRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'comment' => 'required|string',
            'user_id' => 'required|integer|exists:users,id',
        ];
    }

    protected function passedValidation(): void
    {
        $this->replace([
            'comment' => $this->comment,
            'user_id' => (int)$this->user_id,
        ]);
    }

    public function toDto(): AddCommentDto
    {
        $this->validated();
        $data = $this->toArray();

        return new AddCommentDto(
            $data['comment'],
            $data['user_id'],
        );
    }
}