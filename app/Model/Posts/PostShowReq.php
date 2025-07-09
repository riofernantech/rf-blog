<?php

namespace App\Model\Posts;

use App\Domain\User;

class PostShowReq
{
    public ?User $user;
    public int $postId;
    public string $slug;

    public function __construct(?User $user, int $postId, string $slug)
    {
        $this->user = $user;
        $this->postId = $postId;
        $this->slug = $slug;
    }
}
