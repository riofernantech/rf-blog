<?php

namespace App\Domain;

use App\Exception\DomainException;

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
      self::setName($name);
      self::setDesc($desc);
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

  public function update( string $name, string $desc ): void 
  {
      self::setName($name);
      self::setDesc($desc);
  }

  public function getId(): ?int { return $this->id; }
  public function getName(): string { return $this->name; }
  public function getDesc(): string { return $this->desc; }

  public function setName(string $name): void 
  { 
    if (empty($name)) {
      throw new DomainException("Kategori tidak boleh kosong");
    }
    if (strlen($name) > 20) {
      throw new DomainException("Kategori maksimal 20 karakter");
    }
    $this->name = $name;
  }

  public function setDesc(string $desc): void 
  { 
    if (empty($desc)) {
      throw new DomainException("Deskripsi tidak boleh kosong");
    }
    if (strlen($desc) > 200) {
      throw new DomainException("Deskripsi maksimal 200 karakter");
    }

    $this->desc = $desc; 
  }
}