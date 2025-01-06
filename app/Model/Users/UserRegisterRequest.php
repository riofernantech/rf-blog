<?php

namespace App\Model\Users;

use App\Exception\ValidationException;
use App\Helper\Helper;

class UserRegisterRequest
{
    public ?string $name = null;
    public ?string $password = null;
    public ?string $confirm_password = null;
    public ?array $avatar = null;

    public function validate() 
    {
        self::validateName($_POST['name'] ?? null);     
        self::validatePassword($_POST['password'] ?? null);     
        self::validateConfirmPassword($_POST['confirm_password'] ?? null);     
        self::validateAvatar($_FILES['avatar'] ?? null);     
        
    }

    private function validateName(?string $name)
    {
        if (empty($name)) {
            throw new ValidationException("Nama tidak boleh kosong");
        }

        if (strlen($name) > 20) {
            throw new ValidationException("Nama maksimal 20 karakter");
        }

        if (trim($name) === '') {
            throw new ValidationException("Nama tidak boleh hanya berisi spasi");
        }

        $this->name = $name;
    }

    private function validatePassword(?string $password)
    {     
        if (empty($password)) {
            throw new ValidationException("password tidak boleh kosong");
        }

        if (strlen($password) < 5) {
            throw new ValidationException("Password minimal 5 karakter");
        }

        if (trim($password) === '') {
            throw new ValidationException("Password tidak boleh hanya berisi spasi");
        }

        $this->password = $password;
    }

    private function validateConfirmPassword(?string $confirmPassword)
    {
        if (empty($confirmPassword)) {
            throw new ValidationException("confirm password tidak boleh kosong");
        }

        if (strlen($confirmPassword) < 5) {
            throw new ValidationException("Confirm password minimal 5 karakter");
        }

        if (trim($confirmPassword) === '') {
            throw new ValidationException("Confirm password tidak boleh hanya berisi spasi");
        }

        $this->confirm_password = $confirmPassword;
    }

    private function validateAvatar(?array $avatar)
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