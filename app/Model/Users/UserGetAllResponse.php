<?php

namespace App\Model\Users;

use App\Model\Response;

class UserGetAllResponse extends Response
{
    public array $result;

    public function __construct($result, ?string $message = null, int $code = 200)
    {
        $this->result = $result;
        $this->setCode($code);
        $this->setMessage($message);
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