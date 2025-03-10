<?php

namespace App\Model\Users;

use App\Domain\Post;

class UserShowAllResponse
{
    public array $result;

    public function __construct($result)
    {
        $this->result = $result;
    }

    public function toArray(): array
    {
        return [
            "users" => $this->result["users"],
            "totalpages" => $this->result["totalpages"],
            "page" => $this->result["page"]
        ];
    }
}