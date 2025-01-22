<?php

namespace App\Model\Posts;

use App\Domain\Post;

class PostUpdateResponse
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
            "title" => $this->Post->title,
            "slug" => $this->Post->slug,
            "date" => $this->Post->date,
            "status" => $this->Post->status,      
            "body" => $this->Post->body,    
            "thumbnail" => $this->Post->thumbnail,      
            "category_id" => $this->Post->category_id,
            "user_id" => $this->Post->user_id
        ];
    }
}