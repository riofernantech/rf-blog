<?php

namespace App\Model\Users;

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
        self::validateUserId($_POST['id'] ?? null);     
    }

    private function validateUserId($id)
    {
        $this->validation->rules("User ID", $id, [
            "required" => true,
            "mustnum" => true
        ]);

        $this->userId = $this->validation->result();
    }

}