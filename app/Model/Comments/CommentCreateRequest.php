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
        self::validateId($_POST['post_id'] ?? null);             
    }

    private function validateBody($body): void
    {
        $this->body = $this->validation->rules("Komen", $body, [ "required" => true, "max" => 100 ]);
    }

    private function validateId($post_id): void
    {
        $this->postId = $this->validation->rules("Post ID", $post_id, [ "required" => true, "mustnum" => true ]);
    }
}