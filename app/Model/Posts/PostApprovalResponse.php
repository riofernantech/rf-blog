<?php

namespace App\Model\Posts;

use App\Domain\Post;

class PostApprovalResponse
{
    public Post $post;
    private ?string $message;
    private int $code;

    public function __construct(Post $post, $message = null, $code = 200)
    {
        $this->post = $post;
        $this->setMessage($message);
        $this->setCode($code);
    }

    private function setMessage($message): void
    {
        $this->message = $message;
    }

    private function setCode($code): void
    {
        $this->code = $code;
    }

    public function getCode(): int { return $this->code; }

    public function getMessage(): string { return $this->message; }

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