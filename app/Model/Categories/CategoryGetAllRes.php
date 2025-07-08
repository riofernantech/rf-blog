<?php

namespace App\Model\Categories;

use App\Model\Response;

class CategoryGetAllRes extends Response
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
        return $this->result;
    }
}