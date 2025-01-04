<?php

namespace App\Model\Users;

class UserUpdateRequest
{
    public ?int $id = null;
    public ?string $name = null;
    public ?array $avatar = null;
}