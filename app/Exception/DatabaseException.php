<?php

namespace App\Exception;

class DatabaseException extends AppException
{
    public function __construct(string $message = "DB error", int $code = 500)
    {
        parent::__construct($message, $code);
    }
}