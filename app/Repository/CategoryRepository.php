<?php

namespace App\Repository;

use App\Domain\Category;

class CategoryRepository
{
  private \PDO $connection;

  public function __construct(\PDO $connection)
  {
    $this->connection = $connection;
  }
  
  public function findAll(): ?array
  {
    $statement = $this->connection->query("SELECT * FROM category");
    $statement->execute();
      
    try {
      if ($row = $statement->fetchAll($this->connection::FETCH_ASSOC)){
        return $row;
      } else {
        return null;
      }
    } finally {
      $statement->closeCursor();
    }
  }

  public function save(Category $category): Category
  {
    $statement = $this->connection->prepare("INSERT INTO `category` (`name`, `desc`) VALUES (?, ?)");
    $statement->execute([$category->name,$category->desc]);
    return $category;
  }
  
  public function update(Category $category): ?Category
  {
    try {
      if ( self::findById($category->id) != null ) {
        $statement = $this->connection->prepare("UPDATE `category` SET `name` = ?, `desc` = ? WHERE id = ?");
        $statement->execute([$category->name, $category->desc, $category->id]);
        return $category;
      } else {
        return null;
      }
    } catch (Exception $e) {
      throw $e;
    }
    
  }

  public function findById(string $id): ?Category
  {
    $statement = $this->connection->prepare("SELECT `id`, `name`, `desc` FROM `category` WHERE `id` = ?");
    $statement->execute([$id]);

    try {
      if ($row = $statement->fetch()) {
        $category = new Category();
        $category->id = $row["id"];
        $category->name = $row["name"];
        $category->desc = $row["desc"];
        return $category;
      } else {
        return null;
      }
    } finally {
      $statement->closeCursor();
    }
  }

  public function deleteById(Category $category): ?Category
  {
    try {
      if ( self::findById($category->id) != null ) {
        $statement = $this->connection->prepare("DELETE FROM `category` WHERE `id` = ? ");
        $statement->execute([$category->id]);
        return $category;
      } else {
        return null;
      }
    } catch (Exception $e) {
      throw $e;
    }
    
  }
  
  /*
  public function deleteAll(): void
  {
    $this->connection->exec("DELETE FROM posts");
  }
  
  */
  
}
