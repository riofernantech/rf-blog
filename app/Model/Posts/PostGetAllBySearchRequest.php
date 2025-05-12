<?php

namespace App\Model\Posts;

class PostGetAllBySearchRequest
{
    public string $search;
    public int $page;
    public int $limit;
    public string $order;

    public function __construct(string $search, int $page, int $limit, string $order = "DESC")
    {
        $this->search = $search;
        $this->page = $page;
        $this->limit = $limit;
        $this->order = $order;
    }

    public function getOffset(): int
    {
        return ($this->page - 1) * $this->limit;
    }
}
