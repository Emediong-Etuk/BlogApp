<?php

namespace App\Support\Repositories;

use App\Models\User;

class UserRepository
{
    public function create(array $data):User
    {
        return User::query()->create($data);
    }

    public function firstOrCreate(array $first , array $data):User
    {
        return User::query()->firstOrCreate($first, $data);
    }

    public function findByEmail(string $email): ?User
    {
        return User::where('email',$email)->first();
    }

    public function update(string $id, array $data): bool|null
    {
        return User::query()->find($id)->update($data);
    }

}
