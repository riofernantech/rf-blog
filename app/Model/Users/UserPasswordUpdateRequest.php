<?php

namespace App\Model\Users;

use App\Helper\ValidationHelper;

class UserPasswordUpdateRequest
{
    private ValidationHelper $validation;

    public ?int $userId = null;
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
        $this->validation->rules("Password", $oldPassword, [ "required" => true ]);

        $this->oldPassword = $this->validation->result();
    }

    private function validateNewPassword($newPassword)
    {
        $this->validation->rules("Password baru", $newPassword, [ "required" => true ]);

        $this->newPassword = $this->validation->result();
    }

 
}