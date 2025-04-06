<?php

namespace App\Model\Users;

use App\Domain\User;

class UserPasswordUpdateResponse
{
    public User $user;

    public function __construct(User $user)
    {
        $this->user = $user;
    }

    public function toArray(): array
    {
        return [
            "id" => $this->user->getId(),
            "name" => $this->user->getName(),
            "role" => $this->user->getRole(),
            "avatar" => $this->user->getAvatar()      
        ];
    }
}