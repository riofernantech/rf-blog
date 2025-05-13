<?php

namespace App\Model\Posts;

use App\Model\Request;

class PostPublishRequest extends Request
{
    public ?int $userId = null;
    public ?int $postId = null;
    public ?string $publication = null;

    public function __construct()
    {
        parent::__construct();
    }

    public function validate(): void
    {   
        self::validatePostId($_POST['post_id'] ?? null);  
        self::validatePublication($_POST['publication'] ?? null);   
    }

    private function validatePostId($postId)
    {
        $this->postId = $this->validation->rules("Post ID", $postId, [
            "required" => true,
            "mustnum" => true
        ]);
    }

    private function validatePublication($publication)
    {
        $this->publication = $this->validation->rules("Publikasi", $publication, [
            "required" => true,
            "muststring" => true,
            "mustinclude" => [
                "publish",
                "unpublish"
            ]
        ]);
    }

}