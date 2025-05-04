<?php

namespace App\Model\Users;

use App\Domain\User;
use App\Model\Response;

class UserPasswordUpdateResponse extends Response
{
    public User $user;

    public function __construct(User $user, ?string $message = null, int $code = 200)
    {
        $this->user = $user;
        $this->setMessage($message);
        $this->setCode($code);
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