<?php

namespace App\Model\Users;

use App\Exception\ValidationException;
use App\Helper\Helper;
use App\Helper\ImageHelper;
use App\Helper\ValidationHelper;

class UserUpdateRequest
{
    private ValidationHelper $validation;

    public ?int $userId = null;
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
        $this->validation->rules("Nama", $name, [ "required" => true ]);

        $this->name = $this->validation->result();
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