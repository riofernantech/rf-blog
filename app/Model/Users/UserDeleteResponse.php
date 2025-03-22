<?php

namespace App\Model\Users;

use App\Domain\User;

class UserDeleteResponse
{
    public User $user;

    public function __construct(User $user)
    {
        $this->user = $user;
    }

    public function toArray(): array
    {
        return [
            "id" => $this->user->id,
            "name" => $this->user->name,
            "role" => $this->user->role,
            "avatar" => $this->user->avatar      
        ];
    }
}