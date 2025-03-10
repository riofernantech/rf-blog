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
    $user->role = "member";
    $statement = $this->connection->prepare("INSERT INTO users(name, password, role, avatar) VALUES ( ?, ?, ?, ?)");
    $statement->execute([$user->name, $user->password, $user->role, $user->avatar ]);
    return $user;
  }
  
  public function update(User $user): User 
  {
    try {
      $statement = $this->connection->prepare("UPDATE users SET name = ?, password = ?, role = ?, avatar = ? WHERE id = ?");
      $statement->execute([
          $user->name, $user->password, $user->role, $user->avatar, $user->id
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
        $user = new User();
        $user->id = $row["id"];
        $user->name = $row["name"];
        $user->password = $row["password"];
        $user->role = $row["role"];
        $user->avatar = $row["avatar"];
        return $user;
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
        $user = new User();
        $user->id = $row["id"];
        $user->name = $row["name"];
        $user->password = $row["password"];
        $user->role = $row["role"];
        $user->avatar = $row["avatar"];
        return $user;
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
    $statement->execute([$user->id]);
    return $user;
  }
  
}
