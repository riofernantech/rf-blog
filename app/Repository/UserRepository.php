<?php

namespace App\Repository;

use App\Domain\User;

class UserRepository
{
  private \PDO $connection;

  public function __construct(\PDO $connection)
  {
    $this->connection = $connection;
  }

  public function save(User $user): User
  {
    $statement = $this->connection->prepare("INSERT INTO users(name, password, role, avatar) VALUES ( ?, ?, ?, ?)");
    $statement->execute([
      $user->getName(), 
      $user->getPassword(), 
      $user->getRole(), 
      $user->getAvatar() 
    ]);
    return $user;
  }
  
  public function update(User $user): User 
  {
    try {
      $statement = $this->connection->prepare("UPDATE users SET name = ?, password = ?, role = ?, avatar = ? WHERE id = ?");
      $statement->execute([
          $user->getName(), 
          $user->getPassword(), 
          $user->getRole(), 
          $user->getAvatar(), 
          $user->getId()
      ]);
      return $user;
      
    } catch (\Exception $e) {
      throw new \Exception("Gagal update");
    }
  }

  public function findByName(string $name): ?User
  {
    $statement = $this->connection->prepare("SELECT id, name, password, role, avatar FROM users WHERE name = ?");
    $statement->execute([$name]);

    try {
      if ($row = $statement->fetch()) {
        return User::fromArray($row);
      } else {
        return null;
      }
    } finally {
      $statement->closeCursor();
    }
  }

  public function getTotalUsers(): int 
  {
    $statement = $this->connection->query("SELECT COUNT(*) as total FROM users");
    
    $result = $statement->fetch($this->connection::FETCH_ASSOC);
    return (int)$result['total'];
  }

  public function findAllWithPagination($request): ?array
  {
    $statement = $this->connection->prepare(
      "SELECT id, name, role, avatar 
      FROM users
      ORDER BY users.name $request->order
      LIMIT :limit 
      OFFSET :offset"
    );

    $offset = $request->getOffset();
      
    $statement->bindParam(':limit', $request->limit, $this->connection::PARAM_INT);
    $statement->bindParam(':offset', $offset, $this->connection::PARAM_INT);
    $statement->execute();

    try {
      if ($row = $statement->fetchAll($this->connection::FETCH_ASSOC)) {
        return $row;
      } else {
        return null;
      }
    } finally {
      $statement->closeCursor();
    }
  }
  
  public function findById(int $id): ?User
  {
    $statement = $this->connection->prepare("SELECT id, name, password, role, avatar FROM users WHERE id = ?");
    $statement->execute([$id]);

    try {
      if ($row = $statement->fetch()) {
        return User::fromArray($row);
      } else {
        return null;
      }
    } finally {
      $statement->closeCursor();
    }
  }

  public function delete(User $user): ?User
  {
    $statement = $this->connection->prepare("DELETE FROM users WHERE id = ? ");
    $statement->execute([$user->getId()]);
    return $user;
  }

  public function deleteAll(): void
  {
    $this->connection->exec("DELETE FROM users");
  }
  
}
