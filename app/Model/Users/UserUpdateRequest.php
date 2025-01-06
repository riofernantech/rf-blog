<?php

namespace App\Model\Users;

use App\Exception\ValidationException;
use App\Helper\Helper;

class UserUpdateRequest
{
    public ?int $id = null;
    public ?string $name = null;
    public ?array $avatar = null;

    public function validate() 
    {
        self::validateName($_POST['name'] ?? null);     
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