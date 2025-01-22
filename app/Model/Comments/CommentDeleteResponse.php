<?php

namespace App\Model\Comments;

use App\Domain\Comment;

class CommentDeleteResponse
{
    public Comment $comment;

    
    public function __construct(Comment $comment)
    {
        $this->Comment = $comment;
    }

    public function toArray(): array
    {
        return [
            "id" => $this->Comment->id,
            "date" => $this->Comment->date,
            "body" => $this->Comment->body,    
            "post_id" => $this->Comment->post_id,
            "user_id" => $this->Comment->user_id 
        ];
    }
}