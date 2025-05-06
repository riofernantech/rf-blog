<?php

namespace App\Model\Comments;

use App\Model\Request;

class CommentCreateRequest extends Request
{
    public ?string $body = null;
    public ?int $postId = null;
    public ?int $userId = null;

    public function __construct()
    {
        parent::__construct();
    }

    public function validate(): void
    {  
        self::validateBody($_POST['body'] ?? null);   
        self::validatePostId($_POST['post_id'] ?? null);             
    }

    private function validateBody($body): void
    {
        $this->body = $this->validation->rules("Komen", $body, [ "required" => true ]);
    }

    private function validatePostId($postId): void
    {
        $this->postId = $this->validation->rules("Post ID", $postId, [ "required" => true, "mustnum" => true ]);
    }
}