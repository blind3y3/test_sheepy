<?php

declare(strict_types=1);

namespace Modules\Task\Resource;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property int $id
 * @property string $title
 * @property ?string $description
 * @property string $status
 * @property string $priority
 * @property string&Carbon $created_at
 * @property User $user
 */
class TaskResource extends JsonResource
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
        ];
    }
}