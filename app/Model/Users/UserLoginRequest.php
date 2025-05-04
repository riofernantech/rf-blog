<?php

namespace App\Model\Users;

use App\Model\Request;

class UserLoginRequest extends Request
{
    public ?string $name = null;
    public ?string $password = null;

    public function __construct()
    {
        parent::__construct();
    }

    public function validate(): void
    {
        self::validateName($_POST['name'] ?? null);     
        self::validatePassword($_POST['password'] ?? null);     
    }

    private function validateName($name)
    {
        $this->name = $this->validation->rules("Nama", $name, [ "required" => true ]);
    }

    private function validatePassword($password)
    {
        $this->password = $this->validation->rules("Password", $password, [ "required" => true ]);
    }


}