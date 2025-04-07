<?php

namespace App\Model\Users;

use App\Exception\ValidationException;
use App\Helper\Helper;
use App\Helper\ValidationHelper;

class UserDeleteRequest
{
    private ValidationHelper $validation;

    public ?int $userId = null;

    public function __construct()
    {
        $this->validation = new ValidationHelper();
    }

    public function validate() 
    {
        self::validateId($_POST['id'] ?? null);     
    }

    private function validateId($id)
    {
        $this->validation->rules("User ID", $id, [
            "notnull" => true,
            "mustnum" => true
        ]);

        $this->userId = $this->validation->result();
    }

}