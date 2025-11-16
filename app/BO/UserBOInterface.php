<?php

namespace App\BO;

use App\Models\User;
use Illuminate\Support\Collection;

interface UserBOInterface
{
    public function listUsers(): Collection;

    public function getUser(int $id): ?User;

    public function createUser(array $data): User;

    public function updateUser(int $id, array $data): ?User;
}
