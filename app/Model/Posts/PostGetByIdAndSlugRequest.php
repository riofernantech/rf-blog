<?php

namespace App\Model\Posts;

class PostGetByIdAndSlugRequest
{
    public int $postId;
    public string $slug;

    /**
     * @var bool
     * is include with other entity
     * @example true
     */
    public bool $include;

    public function __construct(int $postId, string $slug, bool $include = true)
    {
        $this->postId = $postId;
        $this->slug = $slug;
        $this->include = $include;
    }
}
