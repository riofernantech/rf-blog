<?php

namespace App\Model\Posts;

use App\Domain\Post;

class PostShowByUserResponse
{
    public array $result;

    public function __construct($result)
    {
        $this->result = $result;
    }

    public function toArray(): array
    {
        return [
            "user_id" => $this->result["user_id"],
            "posts" => $this->result["posts"],
            "totalpages" => $this->result["totalpages"],
            "page" => $this->result["page"]
        ];
    }
}