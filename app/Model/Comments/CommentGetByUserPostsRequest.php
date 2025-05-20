<?php

namespace App\Model\Comments;

class CommentGetByUserPostsRequest
{
    public int $userId;
    public int $page;
    public int $limit;
    public string $order;

    public function __construct(int $userId, int $page, int $limit, string $order = "DESC")
    {
        $this->userId = $userId;
        $this->page = $page;
        $this->limit = $limit;
        $this->order = $order;
    }

    public function getOffset(): int
    {
        return ($this->page - 1) * $this->limit;
    }
}
