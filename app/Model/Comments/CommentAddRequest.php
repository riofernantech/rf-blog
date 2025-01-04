<?php

namespace App\Model\Comments;

class CommentAddRequest
{
    public ?string $body = null;
    public ?int $post_id = null;
    public ?int $user_id = null;
}