<?php

namespace App\Exception;

class NotFoundException extends AppException
{
    public function __construct(string $message, int $code = 404)
    {
        parent::__construct($message, $code);
    }
}