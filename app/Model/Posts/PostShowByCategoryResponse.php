<?php

namespace App\Model\Posts;

use App\Domain\Post;

class PostShowByCategoryResponse
{
    public array $result;

    public function __construct($result)
    {
        $this->result = $result;
    }

    public function toArray(): array
    {
        return [
            "category" => $this->result["category"],
            "posts" => $this->result["posts"],
            "totalpages" => $this->result["totalpages"],
            "page" => $this->result["page"]
        ];
    }
}