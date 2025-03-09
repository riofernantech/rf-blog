<?php

namespace App\Model\Comments;

use App\Exception\ValidationException;
use App\Helper\Helper;
use App\Helper\ValidationHelper;

class CommentAddRequest
{
    private ValidationHelper $validation;

    public ?string $body = null;
    public ?int $post_id = null;
    public ?int $user_id = null;

    public function __construct()
    {
        $this->validation = new ValidationHelper();
    }

    public function validate(): void
    {  
        self::validateBody($_POST['body'] ?? null);   
        self::validateId($_POST['post_id'] ?? null);             
    }

    private function validateBody($body)
    {
        $this->validation->rules("Komen", $body, [
            "mustnotarray" => true,
            "notnull" => true,
            "max" => 100
        ]);
        
        $this->body = $body;
    }

    private function validateId($post_id)
    {
        $this->validation->rules("Post ID", $post_id, [
            "mustnotarray" => true,
            "notnull" => true,
            "mustnum" => true
        ]);

        $this->post_id = intval($post_id);
    }
}