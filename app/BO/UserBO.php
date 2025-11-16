<?php

namespace App\BO;

use App\DAO\UserDAOInterface;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;

class UserBO implements UserBOInterface
{
    public function __construct(
        protected UserDAOInterface $userDAO
    ) {}

    public function listUsers(): Collection
    {
        return $this->userDAO->getAll();
    }

    public function getUser(int $id): ?User
    {
        return $this->userDAO->findById($id);
    }

    public function createUser(array $data): User
    {
        // Business rule: Hash password before saving
        $data['password'] = Hash::make($data['password']);

        return $this->userDAO->create($data);
    }

    public function updateUser(int $id, array $data): ?User
    {
        $user = $this->userDAO->findById($id);

        if (! $user) {
            return null;
        }

        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        return $this->userDAO->update($user, $data);
    }
}
