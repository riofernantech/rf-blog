<?php

namespace App\Model\Users;

class UserRegisterRequest
{
    public ?string $name = null;
    public ?string $password = null;
    public ?string $confirm_password = null;
    public ?array $avatar = null;
}