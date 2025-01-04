<?php

namespace App\Model\Posts;

class PostUpdateStatusRequest
{
    public ?int $id = null;
    public ?int $status = null;
    public ?int $user_id = null;
}