<?php

declare(strict_types=1);

namespace Modules\Task\Resource;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Collection;
use Modules\TaskComment\Model\TaskComment;

/**
 * @property int $id
 * @property string $title
 * @property string description
 * @property string $status
 * @property string $priority
 * @property string&Carbon $created_at
 * @property User $user
 * @property TaskComment[]&Collection $comments
 */
class TaskDetailedResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'          => $this->id,
            'title'       => $this->title,
            'description' => $this->description,
            'status'      => $this->status,
            'priority'    => $this->priority,
            'createdAt'   => $this->created_at->format('Y-m-d H:i:s'),
            'user'        => $this->whenLoaded('user', fn() => [
                'id'       => $this->user->id,
                'name'     => $this->user->name,
                'position' => $this->user->position,
            ]),
            'comments'    => $this->whenLoaded('comments', fn() => $this->comments->map(function ($comment) {
                return [
                    'id'        => $comment->id,
                    'comment'   => $comment->comment,
                    'createdAt' => $comment->created_at,
                ];
            })),
        ];
    }
}