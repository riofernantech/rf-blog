<?php

namespace App\Model\Users;

use App\Helper\ValidationHelper;

class UserLoginRequest
{
    private ValidationHelper $validation;

    public ?string $name = null;
    public ?string $password = null;

    public function __construct()
    {
        $this->validation = new ValidationHelper();
    }

    public function validate() 
    {
        self::validateName($_POST['name'] ?? null);     
        self::validatePassword($_POST['password'] ?? null);     
    }

    private function validateName($name)
    {
        $this->validation->rules("Nama", $name, [ "notnull" => true ]);

        $this->name = $this->validation->result();
    }

    private function validatePassword($password)
    {
        $this->validation->rules("Password", $password, [ "notnull" => true ]);

        $this->password = $this->validation->result();
    }


}