<?php

namespace App\Model\Users;

class UserLoginRequest
{
    public ?string $name = null;
    public ?string $password = null;
}