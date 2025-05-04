<?php

namespace App\Domain;

use App\Exception\DomainException;

class User
{
  private ?int $id;
  private string $name;
  private string $password;
  private string $role;
  private string $avatar;

  private function __construct(
    ?int $id,
    string $name,
    string $password,
    string $role,
    string $avatar
  ) {
      $this->id = $id;
      $this->setName($name);
      $this->setPassword($password);
      $this->role = $role;
      $this->setAvatar($avatar);
  }

  public static function fromArray(array $data): self {
    return new self(
        $data['id'],
        $data['name'],
        $data['password'],
        $data['role'],
        $data['avatar']
    );
  }

  public static function register(
    string $name,
    string $hashedPassword,
    string $avatar
  ): self {
      return new self(
          null,
          $name,
          $hashedPassword,
          "member",
          $avatar
      );
  }

  public function getId(): ?int { return $this->id; }
  public function getName(): string { return $this->name; }
  public function getPassword(): string { return $this->password; }
  public function getRole(): string { return $this->role; }
  public function getAvatar(): string { return $this->avatar; }
  public function isMember(): bool { return $this->role == "member"; }
  public function isAdmin(): bool { return $this->role == "admin"; }

  public function setName(string $name): void {
    if (strlen($name) < 5) {
        throw new DomainException("Nama minimal 5 karakter");
    }

    if (strlen($name) > 20) {
        throw new DomainException("Nama maksimal 20 karakter");
    }
    $this->name = $name;
  }

  public function setPassword(string $hashedPassword): void {
    $this->password = $hashedPassword;
  }

  public function setAvatar(string $avatar): void {
    $this->avatar = $avatar;
  }

  public function setMember(): void {
    $this->role = "member";
  }

  public function setAdmin(): void {
    $this->role = "admin";
  }
}