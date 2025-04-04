<?php

namespace App\Domain;

class Category
{
  private ?int $id;
  private string $name;
  private string $desc;

  private function __construct(
    ?int $id,
    string $name,
    string $desc
  ) {
      $this->id = $id;
      $this->name = $name;
      $this->desc = $desc;
  }

  public static function fromArray(array $data): self {
    return new self(
        $data['id'],
        $data['name'],
        $data['desc']
    );
  }

  public static function create(
    string $name,
    string $desc
  ): self {
      return new self(
          null,
          $name,
          $desc
      );
  }

  public function getId(): ?int { return $this->id; }
  public function getName(): string { return $this->name; }
  public function getDesc(): string { return $this->desc; }
}