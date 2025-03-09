<?php

namespace App\Model\Users;

use App\Exception\ValidationException;
use App\Helper\Helper;
use App\Helper\ValidationHelper;

class UserRegisterRequest
{
    private ValidationHelper $validation;

    public ?string $name = null;
    public ?string $password = null;
    public ?string $confirm_password = null;
    public ?array $avatar = null;

    public function __construct()
    {
        $this->validation = new ValidationHelper();
    }

    public function validate() 
    {
        self::validateName($_POST['name'] ?? null);     
        self::validatePassword($_POST['password'] ?? null);     
        self::validateConfirmPassword($_POST['confirm_password'] ?? null);     
        self::validateAvatar($_FILES['avatar'] ?? null);     
    }

    private function validateName($name)
    {
        $this->validation->rules("Nama", $name, [
            "mustnotarray" => true,
            "notnull" => true,
            "max" => 20
        ]);

        $this->name = $name;
    }

    private function validatePassword($password)
    {     
        $this->validation->rules("Password", $password, [
            "mustnotarray" => true,
            "notnull" => true,
            "min" => 5
        ]);

        $this->password = $password;
    }

    private function validateConfirmPassword($confirmPassword)
    {
        $this->validation->rules("Confirm Password", $confirmPassword, [
            "mustnotarray" => true,
            "notnull" => true,
            "min" => 5
        ]);

        $this->confirm_password = $confirmPassword;
    }

    private function validateAvatar($avatar)
    {
         // if avatar is send
        if ( Helper::is_requestImageExist($avatar) && $avatar != null ) {
             $result = Helper::imageUploadValidation($avatar);
            if ($result["result"] == FALSE) {
                throw new ValidationException($result["message"]);
            } elseif ($result["result"] == TRUE) {
                $this->avatar = $avatar;
            }
        } else {
            $this->avatar = null;
        }

    }
}