<?php

namespace App\Model\Posts;

use App\Domain\Post;

class PostUpdateStatusResponse
{
    public Post $post;

    public function __construct(Post $post)
    {
        $this->Post = $post;
    }

    public function toArray(): array
    {
        return [
            "id" => $this->Post->id,
            "status" => $this->Post->status   
        ];
    }
}