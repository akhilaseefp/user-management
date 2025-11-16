<?php

namespace App\DAO;

use App\Models\User;
use Illuminate\Support\Collection;

interface UserDAOInterface
{
    public function getAll(): Collection;

    public function findById(int $id): ?User;

    public function create(array $data): User;

    public function update(User $user, array $data): User;
}
