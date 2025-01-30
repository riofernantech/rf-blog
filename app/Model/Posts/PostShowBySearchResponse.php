<?php

namespace App\Model\Posts;

use App\Domain\Post;

class PostShowBySearchResponse
{
    public array $result;

    public function __construct($result)
    {
        $this->result = $result;
    }

    public function toArray(): array
    {
        return [
            "search" => $this->result["search"],
            "posts" => $this->result["posts"],
            "totalpages" => $this->result["totalpages"],
            "page" => $this->result["page"]
        ];
    }
}