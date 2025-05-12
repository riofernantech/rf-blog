<?php

namespace App\Model\Posts;

use App\Model\Response;

class PostGetByIdAndSlugResponse extends Response
{
    public array $result;

    public function __construct(Array $result, ?string $message = null, int $code = 200)
    {
        $this->result = $result;
        $this->setMessage($message);
        $this->setCode($code);
    }

    public function toArray(): array
    {
        return [
            $this->result
        ];
    }
}