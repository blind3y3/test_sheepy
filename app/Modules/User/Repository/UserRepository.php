<?php

declare(strict_types=1);

namespace Modules\User\Repository;

use App\Models\User;
use Modules\User\Enum\UserPosition;

class UserRepository
{
    public function findByRole(string $role): ?User
    {
        return User::query()
            ->where('position', $role)
            ->first();
    }
}