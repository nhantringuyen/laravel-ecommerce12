<?php

namespace App\Repositories;

use App\Models\User;

class UserRepository extends BaseRepository
{
    protected function getModelClass(): string
    {
        return User::class;
    }

    // Optional: thêm method đặc biệt cho user
    public function findByEmail(string $email): ?User
    {
        return $this->model->where('email', $email)->first();
    }
}
