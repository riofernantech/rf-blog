<?php

namespace App\Model\Posts;

use App\Model\Request;

class PostDeleteRequest extends Request
{
    public ?int $postId = null;
    public ?int $userId = null;

    public function __construct()
    {
        parent::__construct();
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