<?php

declare(strict_types=1);

namespace Modules\TaskComment\Resource;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property int $id
 * @property int task_id
 * @property int user_id
 * @property string comment
 * @property string&Carbon $created_at
 */
class TaskCommentResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'        => $this->id,
            'taskId'    => $this->task_id,
            'userId'    => $this->user_id,
            'comment'   => $this->comment,
            'createdAt' => $this->created_at->format('Y-m-d H:i:s'),
        ];
    }
}