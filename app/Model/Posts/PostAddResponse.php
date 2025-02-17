<?php

namespace App\Model\Posts;

use App\Domain\Post;

class PostAddResponse
{
    public Post $post;

    public function __construct(Post $post)
    {
        $this->Post = $post;
    }

    public function toArray(): array
    {
        return [
            "title" => $this->Post->title,
            "slug" => $this->Post->slug,
            "created_at" => $this->Post->created_at,
            "updated_at" => $this->Post->updated_at,
            "status" => $this->Post->status,      
            "tags" => $this->Post->tags,      
            "body" => $this->Post->body,    
            "thumbnail" => $this->Post->thumbnail,      
            "category_id" => $this->Post->category_id,
            "user_id" => $this->Post->user_id
        ];
    }
}