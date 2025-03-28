<?php

namespace App\Domain;

use App\Exception\DomainException;

class PostMessage {
    private ?int $id;
    private int $post_id;
    private string $body;
    private int $is_read;
    private string $created_at;

    private function __construct(
        ?int $id,
        int $post_id,
        string $body,
        int $is_read,
        string $created_at
    ) {
        $this->id = $id;
        $this->setPostId($post_id);
        $this->setBody($body);
        $this->is_read = $is_read;
        $this->created_at = $created_at;
    }

    // set from database
    // have to match with assoc array from repo
    public static function fromArray(array $data): self {
        return new self(
            $data['id'],
            $data['post_id'],
            $data['body'],
            $data['is_read'],
            $data['created_at']
        );
    }

    // Factory method untuk membuat pesan post
    public static function createPostMessage(
        int $post_id,
        string $body,
        int $is_read
    ): self {
        return new self(
            null,
            $post_id,
            $body,
            $is_read,
            date('Y-m-d H:i:s')
        );
    }

    // Factory method untuk update pesan post
    public function updatePostMessage(
        int $post_id,
        string $body,
        int $is_read
    ): void 
    {
        $this->setPostId($post_id);
        $this->setBody($body);
        $this->$is_read = 0;
        $this->updateTimestamp();
    }

    public function getId(): ?int { return $this->id; }
    public function getPostId(): int { return $this->post_id; }
    public function getBody(): string { return $this->body; }
    public function getCreatedAt(): string { return $this->created_at; }

    private function setBody(string $body): void {
        if (empty($body)) {
            throw new DomainException("Pesan tidak boleh kosong");
        }
        $this->body = $body;
    }

    private function setPostId(int $post_id): void {
        if (empty($post_id)) {
            throw new DomainException("PostId tidak boleh kosong");
        }
        if (!is_numeric($post_id) || $post_id < 1) {
            throw new DomainException("PostId harus angka");
        }
        $this->post_id = $post_id;
    }

    public function markAsRead(): void {
        $this->is_read = 1;
    }

    public function isRead(): int {
        return $this->is_read;
    }

    private function updateTimestamp(): void {
        $this->created_at = date("Y-m-d H:i:s");
    }
}