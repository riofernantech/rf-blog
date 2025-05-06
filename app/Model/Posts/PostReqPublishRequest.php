<?php

namespace App\Model\Posts;

use App\Helper\ValidationHelper;
use App\Model\Request;

class PostReqPublishRequest extends Request
{
    public ?int $userId = null;
    public ?int $postId = null;

    public function __construct()
    {
        $this->validation = new ValidationHelper();
    }

    public function validate(): void
    {   
        self::validatePostId($_POST['post_id'] ?? null);     
    }

    private function validatePostId($postId)
    {
        $this->postId = $this->validation->rules("Post ID", $postId, [
            "required" => true,
            "mustnum" => true
        ]);
    }

}