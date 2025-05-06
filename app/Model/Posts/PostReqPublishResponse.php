<?php

namespace App\Model\Posts;

use App\Domain\Post;
use App\Model\Response;

class PostReqPublishResponse extends Response
{
    public Post $post;

    public function __construct(Post $post, ?string $message = null, int $code = 200)
    {
        $this->post = $post;
        $this->setMessage($message);
        $this->setCode($code);
    }

    public function toArray(): array
    {
        return [
            "id" => $this->post->getId(),
            "user_id" => $this->post->getUserId(),
            "category_id" => $this->post->getCategoryId(),
            "title" => $this->post->getTitle(),
            "body" => "Content...",    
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