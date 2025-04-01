<?php

namespace App\Domain;

use App\Exception\DomainException;

class Session
{
    private string $id;
    private int $user_id;

    private function __construct(
        string $id,
        int $user_id
    ) {
        $this->id = $id;
        $this->user_id = $user_id;
    }

    public static function fromArray(array $data): self {
        return new self(
            $data['id'],
            $data['user_id']
        );
    }

    public static function create(
        string $id,
        int $user_id
    ): self {
        return new self(
            $id,
            $user_id
        );
    }

    public function getId(): string { return $this->id; }
    public function getUserId(): int { return $this->user_id; }
}