<?php

namespace App\Model\Comments;

use App\Domain\Comment;

class ShowByUserPostsResponse
{
    public array $result;

    public function __construct($result)
    {
        $this->result = $result;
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