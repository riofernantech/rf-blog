<?php

namespace App\Model\Posts;

class PostGetAllByCategoryRequest
{
    public string $category;
    public int $page;
    public int $limit;
    public string $order;

    public function __construct(string $category, int $page, int $limit, string $order = "DESC")
    {
        $this->category = $category;
        $this->page = $page;
        $this->limit = $limit;
        $this->order = $order;
    }

    public function getOffset(): int
    {
        return ($this->page - 1) * $this->limit;
    }
}
