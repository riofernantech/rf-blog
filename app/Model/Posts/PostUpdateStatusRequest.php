<?php

namespace App\Model\Posts;

use App\Exception\ValidationException;
use App\Helper\ValidationHelper;

class PostUpdateStatusRequest
{
    private ValidationHelper $validation;

    public ?int $user_id = null;
    public ?int $id = null;
    public ?int $status = null;

    public function __construct()
    {
        $this->validation = new ValidationHelper();
    }

    public function validate() 
    {
        self::validateStatus($_POST['status'] ?? null);     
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

    private function validateStatus($status)
    {
        $this->validation->rules("Status", $status, [
            "notnull" => true,
            "mustinclude" => [0, 1]
        ]);

        $this->status = intval($this->validation->result());
    }
}