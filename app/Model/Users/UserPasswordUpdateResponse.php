<?php

namespace App\Model\Users;

use App\Domain\User;

class UserPasswordUpdateResponse
{
    public User $user;

    public function __construct(User $user)
    {
        $this->User = $user;
    }

    public function toArray(): array
    {
        return [
            "id" => $this->User->id,
            "name" => $this->User->name,
            "role" => $this->User->role,
            "avatar" => $this->User->avatar      
        ];
    }
}