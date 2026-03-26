<?php

namespace App\Repositories\Eloquent;

use App\Models\User;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Eloquent\Collection;

class UserRepository implements UserRepositoryInterface
{
    public function all() : Collection
    {
        return User::all();
    }

    public function find(int $id) : ?User
    {
        return User::find($id);
    }

    public function create(array $data) : User
    {
        return User::create($data);
    }

    public function update(int $id, array $data) : User
    {
        $user = User::findOrFail($id);
        $user->update($data);
        return $user;
    }

    public function delete(int $id) : bool
    {
        $user = User::findOrFail($id);
        return $user->delete();
    }
}