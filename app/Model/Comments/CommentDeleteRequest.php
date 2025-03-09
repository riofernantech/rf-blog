<?php

namespace App\Model\Comments;

use App\Exception\ValidationException;
use App\Helper\ValidationHelper;

class CommentDeleteRequest
{
    private ValidationHelper $validation;

    public ?int $id = null;
    public ?int $user_id = null;

    public function __construct()
    {
        $this->validation = new ValidationHelper();
    }

    public function validate(): void
    {
        self::validateId($_POST['id'] ?? null);             
    }

    private function validateId($id)
    {
        $this->validation->rules("Comment ID", $id, [
            "mustnotarray" => true,
            "notnull" => true,
            "mustnum" => true
        ]);

        $this->id = intval($id);
    }
}