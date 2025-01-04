<?php

namespace App\Model\Posts;

class PostUpdateRequest
{
    public ?int $id = null;
    public ?string $title = null;
    public ?int $status = null;
    public ?string $body = null;
    public ?array $thumbnail = null;
    public ?int $category_id = null;
    public ?int $user_id = null;
}