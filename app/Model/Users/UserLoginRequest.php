<?php

namespace App\Model\Users;

use App\Exception\ValidationException;
use App\Helper\Helper;

class UserLoginRequest
{
    public ?string $name = null;
    public ?string $password = null;

    public function validate() 
    {
        self::validateName($_POST['name'] ?? null);     
        self::validatePassword($_POST['password'] ?? null);     
    }

    private function validateName(?string $name)
    {
        if (empty($name)) {
            throw new ValidationException("Nama tidak boleh kosong");
        }

        $this->name = $name;
    }

    private function validatePassword(?string $password)
    {     
        if (empty($password)) {
            throw new ValidationException("password tidak boleh kosong");
        }

        $this->password = $password;
    }
}