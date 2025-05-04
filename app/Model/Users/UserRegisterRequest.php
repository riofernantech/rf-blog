<?php

namespace App\Model\Users;

use App\Exception\ValidationException;
use App\Helper\Helper;
use App\Helper\ImageHelper;
use App\Model\Request;

class UserRegisterRequest extends Request
{
    public ?string $name = null;
    public ?string $password = null;
    public ?string $confirm_password = null;
    public ?array $avatar = null;

    public function __construct()
    {
       parent::__construct();
    }

    public function validate(): void
    {
        self::validateName($_POST['name'] ?? null);     
        self::validatePassword($_POST['password'] ?? null);     
        self::validateConfirmPassword($_POST['confirm_password'] ?? null);     
        self::validateAvatar($_FILES['avatar'] ?? null);     
    }

    private function validateName($name)
    {
        $this->name = $this->validation->rules("Nama", $name, [ "required" => true ]);
    }

    private function validatePassword($password)
    {     
        $this->password = $this->validation->rules("Password", $password, [ "required" => true ]);
    }

    private function validateConfirmPassword($confirmPassword)
    {
        $this->confirm_password = $this->validation->rules("Confirm Password", $confirmPassword, [ "required" => true ]);
    }

    private function validateAvatar($avatar)
    {
         // if avatar is send
        if ( Helper::is_requestFileExist($avatar) && $avatar != null ) {
             $result = ImageHelper::validationImage($avatar);
            if ($result["result"] == false) {
                throw new ValidationException($result["message"]);
            } elseif ($result["result"] == true) {
                $this->avatar = $avatar;
            }
        } else {
            $this->avatar = null;
        }

    }
}