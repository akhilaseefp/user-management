<?php

namespace App\Services;

use App\BO\UserBOInterface;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class UserService implements UserServiceInterface
{
    public function __construct(
        protected UserBOInterface $userBO
    ) {}

    public function getAllUsers(): Collection
    {
        // Cache key
        $cacheKey = 'users.all';

        return Cache::remember($cacheKey, 60, function () {
            return $this->userBO->listUsers();
        });
    }

    public function getUserById(int $id): ?User
    {
        $cacheKey = "users.{$id}";

        return Cache::remember($cacheKey, 60, function () use ($id) {
            return $this->userBO->getUser($id);
        });
    }

    public function createUser(array $data): User
    {
        $user = $this->userBO->createUser($data);

        // Invalidate relevant caches
        Cache::forget('users.all');
        Cache::forget("users.{$user->id}");

        return $user;
    }

    public function updateUser(int $id, array $data): ?User
    {
        $user = $this->userBO->updateUser($id, $data);

        if ($user) {
            Cache::forget('users.all');
            Cache::forget("users.{$id}");
        }

        return $user;
    }
}
