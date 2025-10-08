<?php

declare(strict_types=1);

namespace Modules\User\Service;

use App\Models\User;
use Modules\User\Enum\UserPosition;
use Modules\User\Exception\ManagerNotFoundException;
use Modules\User\Repository\UserRepository;

readonly class UserService
{
    public function __construct(
        private UserRepository $userRepository,
    ) {
    }

    /**
     * @throws ManagerNotFoundException
     */
    public function tryGetFirstManager(): User
    {
        return $this->userRepository->findByRole(UserPosition::manager->name) ?? throw new ManagerNotFoundException();
    }

    public function getById(int $id): User
    {
        return User::query()->where('id', $id)->first();
    }
}