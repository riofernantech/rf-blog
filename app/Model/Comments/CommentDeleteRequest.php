<?php

namespace App\Model\Comments;

use App\Model\Request;

class CommentDeleteRequest extends Request
{
    public ?int $commentId = null;
    public ?int $userId = null;

    public function __construct()
    {
        parent::__construct();
    }

    public function validate(): void
    {
        self::validateId($_POST['comment_id'] ?? null);             
    }

    private function validateId($commentId)
    {
        $this->commentId = $this->validation->rules("Comment ID", $commentId, [ "required" => true, "mustnum" => true ]);
    }
}