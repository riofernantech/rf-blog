<?php

namespace App\Model\Comments;

class CommentDeleteRequest
{
    public ?int $id = null;
    public ?int $user_id = null;
}