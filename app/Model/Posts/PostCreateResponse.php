<?php

namespace App\Model\Posts;

use App\Domain\Post;

class PostCreateResponse
{
    public Post $post;

    public function __construct(Post $post)
    {
        $this->post = $post;
    }

    public function toArray(): array
    {
        return [
            "id" => $this->post->getId(),
            "user_id" => $this->post->getUserId(),
            "category_id" => $this->post->getCategoryId(),
            "title" => $this->post->getTitle(),
            "body" => $this->post->getBody(),    
            "thumbnail" => $this->post->getThumbnail(),      
            "slug" => $this->post->getSlug(),
            "tags" => $this->post->getTags(),      
            "is_draft" => $this->post->isDraft(),      
            "is_published" => $this->post->isPublished(),      
            "is_approved" => $this->post->isApproved(),      
            "created_at" => $this->post->getCreatedAt(),
            "updated_at" => $this->post->getUpdatedAt(),
        ];
    }
}