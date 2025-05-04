<?php

namespace App\Model\Users;

use App\Helper\Helper;
use App\Model\Request;
use App\Helper\ImageHelper;
use App\Exception\ValidationException;

class UserUpdateRequest extends Request
{
    public ?int $userId = null;
    public ?string $name = null;
    public ?array $avatar = null;

    public function __construct()
    {
        parent::__construct();
    }

    public function validate(): void
    {
        self::validateName($_POST['name'] ?? null);     
        self::validateAvatar($_FILES['avatar'] ?? null);     
    }

    private function validateName($name)
    {
        $this->name = $this->validation->rules("Nama", $name, [ "required" => true ]);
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