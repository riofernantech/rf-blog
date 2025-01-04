<?php

namespace App\Model\Users;

class UserPasswordUpdateRequest
{
    public ?int $id = null;
    public ?string $oldPassword = null;
    public ?string $newPassword = null;
}