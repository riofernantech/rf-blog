<?php

namespace App\Model\Posts;

use App\Exception\ValidationException;
use App\Helper\ValidationHelper;

class PostDeleteRequest
{
    private ValidationHelper $validation;

    public ?int $postId = null;
    public ?int $userId = null;

    public function __construct()
    {
        $this->validation = new ValidationHelper();
    }

    public function validate() 
    {
        self::validatePostId($_POST['post_id'] ?? null);     
    }

    private function validatePostId($id)
    {
        $this->validation->rules("Post ID", $id, [
            "required" => true,
            "mustnum" => true
        ]);

        $this->postId = intval($this->validation->result());
    }

}