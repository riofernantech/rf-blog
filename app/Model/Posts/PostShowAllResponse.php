<?php

namespace App\Model\Posts;

use App\Domain\Post;

class PostShowAllResponse
{
    public array $result;

    public function __construct($result)
    {
        $this->result = $result;
    }

    public function toArray(): array
    {
        return [
            "posts" => $this->result["posts"],
            "totalpages" => $this->result["totalpages"],
            "page" => $this->result["page"]
        ];
    }
}