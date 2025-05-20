<?php

namespace App\Model\Comments;

use App\Model\Response;

class CommentGetByUserPostsResponse extends Response
{
    public array $result;

    public function __construct($result, ?string $message = null, int $code = 200)
    {
        $this->result = $result;
        $this->setMessage($message);
        $this->setCode($code);
    }

    public function toArray(): array
    {
        return [
            "comments" => $this->result["comments"],
            "totalpages" => $this->result["totalpages"],
            "page" => $this->result["page"]
        ];
    }
}