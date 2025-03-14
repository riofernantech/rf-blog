<?php

namespace App\Model\Posts;

class PostShowByUserRequest
{
    public int $user_id;
    public int $status;
    public int $page;
    public int $limit;
    public string $order;

    public function __construct(int $user_id, int $status, int $page, int $limit, string $order = "DESC")
    {
        $this->user_id = $user_id;
        $this->status = $status;
        $this->page = $page;
        $this->limit = $limit;
        $this->order = $order;
    }

    public function getOffset(): int
    {
        return ($this->page - 1) * $this->limit;
    }
}
