<?php

namespace App\Model\Posts;

use App\Model\Response;

class PostGetAllByCategoryResponse extends Response
{
    public array $result;

    public function __construct($result, ?string $message = null, int $code = 200)
    {
        $this->result = $result;
        $this->setMessage($message);
        $this->setCode($code);
    }

    public function toArray(): array
    {
        return [
            "category" => $this->result["category"],
            "posts" => $this->result["posts"],
            "totalpages" => $this->result["totalpages"],
            "page" => $this->result["page"]
        ];
    }
}