<?php

namespace App\Model\Posts;

class PostGetAllByUserRequest
{
    public int $userId;
    public int $isDraft;
    public int $isPublished;
    public int $page;
    public int $limit;
    public string $order;

    public function __construct(
        int $userId,
        int $isDraft,
        int $isPublished,
        int $page, 
        int $limit, 
        string $order = "DESC")
    {
        $this->userId = $userId;
        $this->isDraft = $isDraft;
        $this->isPublished = $isPublished;
        $this->page = $page;
        $this->limit = $limit;
        $this->order = $order;
    }

    public function getOffset(): int
    {
        return ($this->page - 1) * $this->limit;
    }
}
