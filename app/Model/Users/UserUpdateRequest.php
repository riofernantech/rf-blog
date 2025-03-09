<?php

namespace App\Model\Users;

use App\Exception\ValidationException;
use App\Helper\Helper;
use App\Helper\ValidationHelper;

class UserUpdateRequest
{
    private ValidationHelper $validation;

    public ?int $id = null;
    public ?string $name = null;
    public ?array $avatar = null;

    public function __construct()
    {
        $this->validation = new ValidationHelper();
    }

    public function validate() 
    {
        self::validateName($_POST['name'] ?? null);     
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