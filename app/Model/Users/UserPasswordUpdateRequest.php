<?php

namespace App\Model\Users;

use App\Exception\ValidationException;
use App\Helper\Helper;
use App\Helper\ValidationHelper;

class UserPasswordUpdateRequest
{
    private ValidationHelper $validation;

    public ?int $id = null;
    public ?string $oldPassword = null;
    public ?string $newPassword = null;

    public function __construct()
    {
        $this->validation = new ValidationHelper();
    }

    public function validate() 
    {
        self::validateOldPassword($_POST['old_password'] ?? null);     
        self::validateNewPassword($_POST['new_password'] ?? null);     
    }

    private function validateOldPassword($oldPassword)
    {
        $this->validation->rules("Password", $oldPassword, [
            "mustnotarray" => true,
            "notnull" => true
        ]);

        $this->oldPassword = $oldPassword;
    }

    private function validateNewPassword($newPassword)
    {
        $this->validation->rules("Password baru", $newPassword, [
            "mustnotarray" => true,
            "notnull" => true,
            "min" => 5
        ]);

        $this->newPassword = $newPassword;
    }

 
}