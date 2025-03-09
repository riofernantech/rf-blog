<?php

namespace App\Model\Posts;

use App\Exception\ValidationException;
use App\Helper\ValidationHelper;

class PostDeleteRequest
{
    private ValidationHelper $validation;

    public ?int $id = null;
    public ?int $user_id = null;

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
        $this->validation->rules("Post ID", $id, [
            "notnull" => true,
            "trim" => true,
            "mustnum" => true
        ]);

        $this->id = intval($this->validation->result());
    }

}