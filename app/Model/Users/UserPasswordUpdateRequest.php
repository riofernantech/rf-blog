<?php

namespace App\Model\Users;

use App\Exception\ValidationException;
use App\Helper\Helper;

class UserPasswordUpdateRequest
{
    public ?int $id = null;
    public ?string $oldPassword = null;
    public ?string $newPassword = null;

    public function validate() 
    {
        self::validateOldPassword($_POST['old_password'] ?? null);     
        self::validateNewPassword($_POST['new_password'] ?? null);     
    }

    private function validateOldPassword(?string $oldPassword)
    {
        if (empty($oldPassword)) {
            throw new ValidationException("Password tidak boleh kosong");
        }

        $this->oldPassword = $oldPassword;
    }

    private function validateNewPassword(?string $newPassword)
    {
        if (empty($newPassword)) {
            throw new ValidationException("Password baru tidak boleh kosong");
        }

        if (strlen($newPassword) < 5) {
            throw new ValidationException("Password baru minimal 5 karakter");
        }

        if (trim($newPassword) === '') {
            throw new ValidationException("Password baru tidak boleh hanya berisi spasi");
        }

        $this->newPassword = $newPassword;
    }

 
}