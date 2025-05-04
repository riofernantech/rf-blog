<?php

namespace App\Model\Users;

use App\Model\Request;

class UserPasswordUpdateRequest extends Request
{
    public ?int $userId = null;
    public ?string $oldPassword = null;
    public ?string $newPassword = null;

    public function __construct()
    {
        parent::__construct();
    }

    public function validate(): void 
    {
        self::validateOldPassword($_POST['old_password'] ?? null);     
        self::validateNewPassword($_POST['new_password'] ?? null);     
    }

    private function validateOldPassword($oldPassword)
    {
        $this->oldPassword = $this->validation->rules("Password", $oldPassword, [ "required" => true ]);
    }

    private function validateNewPassword($newPassword)
    {
        $this->newPassword = $this->validation->rules("Password baru", $newPassword, [ "required" => true ]);
    }

 
}