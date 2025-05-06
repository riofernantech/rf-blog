<?php

namespace App\Model\Comments;

use App\Domain\Comment;
use App\Model\Response;

class CommentCreateResponse extends Response
{
    public Comment $comment;

    public function __construct(Comment $comment, ?string $message = null, int $code = 200)
    {
        $this->comment = $comment;
        $this->setMessage($message);
        $this->setCode($code);
    }

    public function toArray(): array
    {
        return [
            "post_id" => $this->comment->getPostId(),
            "user_id" => $this->comment->getUserId(), 
            "date" => $this->comment->getDate(),
            "body" => $this->comment->getBody()   
        ];
    }
}