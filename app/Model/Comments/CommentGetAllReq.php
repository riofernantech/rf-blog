<?php

namespace App\Model\Comments;

class CommentGetAllReq
{
    public int $page;
    public int $limit;
    public string $order;

    public function __construct(int $page, int $limit, string $order = "DESC")
    {
        $this->page = $page;
        $this->limit = $limit;
        $this->order = $order;
    }

    public function getOffset(): int
    {
        return ($this->page - 1) * $this->limit;
    }
}
