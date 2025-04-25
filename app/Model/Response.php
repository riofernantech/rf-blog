<?php

namespace App\Model;

abstract class Response
{
    protected int $code = 200;
    protected ?string $message = null;

    abstract public function toArray(): array;

    protected function setMessage(?string $message): void
    {
        $this->message = $message;
    }

    protected function setCode(int $code): void
    {
        $this->code = $code;
    }

    public function getCode(): int
    {
        return $this->code;
    }

    public function getMessage(): string
    {
        return $this->message ?? '';
    }

    protected function sanitizeMessage(string $msg): string
    {
        return trim(strip_tags($msg));
    }
}
