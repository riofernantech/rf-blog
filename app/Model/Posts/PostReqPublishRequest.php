<?php

namespace App\Model\Posts;

use App\Exception\ValidationException;
use App\Helper\ValidationHelper;

class PostReqPublishRequest
{
    private ValidationHelper $validation;

    public ?int $userId = null;
    public ?int $postId = null;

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