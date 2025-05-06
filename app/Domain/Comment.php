<?php

namespace App\Domain;

use App\Exception\DomainException;

class Comment
{
  private ?int $id;
  private string $date;
  private string $body;
  private int $post_id;
  private int $user_id;

  private function __construct(
    ?int $id,
    string $date,
    string $body,
    int $post_id,
    int $user_id
  ) {
      $this->id = $id;
      $this->date = $date;
      $this->setBody($body);
      $this->post_id = $post_id;
      $this->user_id = $user_id;
  }

  public static function fromArray(array $data): self {
    return new self(
        $data['id'],
        $data['date'],
        $data['body'],
        $data['post_id'],
        $data['user_id']
    );
  }

  public static function create(
    string $body,
    int $post_id,
    int $user_id
  ): self {
      return new self(
          null,
          date('Y-m-d H:i:s'),
          $body,
          $post_id,
          $user_id
      );
  }

  public function getId(): ?int { return $this->id; }
  public function getBody(): string { return $this->body; }
  public function getPostId(): int { return $this->post_id; }
  public function getUserId(): int { return $this->user_id; }
  public function getDate(): string { return $this->date; }

  private function setBody(string $body): void {
    if (empty($body)) {
        throw new DomainException("Komentar tidak boleh kosong");
    }
    if (strlen($body) > 250) {
        throw new DomainException("Komentar tidak boleh lebih dari 250 karakter");
    }
    
    $this->body = $body;
  }
}