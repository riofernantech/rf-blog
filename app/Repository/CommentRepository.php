<?php

namespace App\Repository;

use App\Domain\Comment;

class CommentRepository
{
  private \PDO $connection;

  public function __construct(\PDO $connection)
  {
    $this->connection = $connection;
  }

  public function save(Comment $comment): Comment
  {
    $statement = $this->connection->prepare("INSERT INTO `comments` (`date`, `body`, `post_id`, `user_id`) VALUES (?, ?, ?, ?)");
    $statement->execute([
      $comment->getDate(),
      $comment->getBody(),
      $comment->getPostId(),
      $comment->getUserId()
    ]);
    return $comment;
  }
  
  public function update(Comment $comment): ?Comment
  {
    try {
      if ( self::findById($comment->getId()) != null ) {
        $statement = $this->connection->prepare("UPDATE `comments` SET `date` = ?, `body` = ?, `post_id` = ?, `user_id` = ? WHERE `id` = ?");
        $statement->execute([
          $comment->getDate(),
          $comment->getBody(),
          $comment->getPostId(),
          $comment->getUserId(),
          $comment->getId()
        ]);
        return $comment;
      } else {
        return null;
      }
    } catch (\Exception $e) {
      throw $e;
    }
    
  }

  public function findAllWithPagination($request): ?array
  {
    $statement = $this->connection->prepare(
      "SELECT comments.id, comments.date, comments.body, comments.post_id, comments.user_id, 
       users.name AS user_name, users.avatar AS user_avatar, posts.id AS post_id, posts.slug AS post_slug
       FROM comments 
       JOIN users ON comments.user_id = users.id
       JOIN posts ON comments.post_id = posts.id 
       ORDER BY comments.date $request->order
       LIMIT :limit
       OFFSET :offset"
    );

    $offset = $request->getOffset();

    $statement->bindParam(':limit', $request->limit, $this->connection::PARAM_INT);
    $statement->bindParam(':offset', $offset, $this->connection::PARAM_INT);
    $statement->execute();
    
    try {
      if ($comments = $statement->fetchAll($this->connection::FETCH_ASSOC)){
        return $comments;
      } else {
        return null;
      }
    } catch (\Exception $e) {
      throw new \Exception("Gagal ambil data" . $e->getMessage());
    } finally {
      $statement->closeCursor();
    }

  }

  public function getTotal()
  {
    $statement = $this->connection->prepare(
      "SELECT COUNT(*) as total 
       FROM comments 
       JOIN users ON comments.user_id = users.id 
       JOIN posts ON comments.post_id = posts.id"
    );

    $statement->execute();
    
    $result = $statement->fetch($this->connection::FETCH_ASSOC);
    return (int)$result['total'];
  }

  public function findById(int $id): ?Comment
  {
    $statement = $this->connection->prepare("SELECT `id`, `date`, `body`, `post_id`, `user_id` FROM `comments` WHERE `id` = ?");
    $statement->execute([$id]);

    try {
      if ($row = $statement->fetch()) {
        return Comment::fromArray($row);
      } else {
        return null;
      }
    } finally {
      $statement->closeCursor();
    }
  }

  public function findByBody(string $body): ?Comment
  {
    $statement = $this->connection->prepare("SELECT `id`, `date`, `body`, `post_id`, `user_id` FROM `comments` WHERE `body` = ? ");
    $statement->execute([$body]);

    try {
      if ($row = $statement->fetch()) {
        return Comment::fromArray($row);
      } else {
        return null;
      }
    } finally {
      $statement->closeCursor();
    }
  }
  
  public function findByPostId(int $post_id, $relation = TRUE): ?array
  {
    $statement = $this->connection->prepare("SELECT comments.id, comments.date, comments.body, comments.post_id, comments.user_id, users.name as user_name, users.avatar as user_avatar FROM comments JOIN users ON comments.user_id = users.id WHERE comments.post_id = ?");
    if ($relation == FALSE) {
      $statement = $this->connection->prepare("SELECT * FROM comments WHERE comments.post_id = ?");
    }
    
    try {
      $statement->execute([$post_id]);
      if ($comments = $statement->fetchAll($this->connection::FETCH_ASSOC) ){
        return $comments;
      } else {
        return null;
      }
    } catch (\Exception $e) {
      throw new \Exception("Gagal ambil data" . $e->getMessage());
    } finally {
      $statement->closeCursor();
    }
    
  }

  public function findByUserPosts($request): ?array
  {
    $statement = $this->connection->prepare(
      "SELECT comments.id, comments.date, comments.body, comments.post_id, comments.user_id, 
       users.name AS user_name, users.avatar AS user_avatar, posts.id AS post_id, posts.slug AS post_slug
       FROM comments 
       JOIN users ON comments.user_id = users.id 
       JOIN posts ON comments.post_id = posts.id 
       WHERE posts.user_id = :user_id
       LIMIT :limit
       OFFSET :offset"
    );

    $offset = $request->getOffset();

    $statement->bindParam(':user_id', $request->user_id, $this->connection::PARAM_STR);
    $statement->bindParam(':limit', $request->limit, $this->connection::PARAM_INT);
    $statement->bindParam(':offset', $offset, $this->connection::PARAM_INT);
    $statement->execute();
    
    try {
      if ($comments = $statement->fetchAll($this->connection::FETCH_ASSOC)){
        return $comments;
      } else {
        return null;
      }
    } catch (\Exception $e) {
      throw new \Exception("Gagal ambil data" . $e->getMessage());
    } finally {
      $statement->closeCursor();
    }

  }

  public function getTotalByUserPosts(int $user_id)
  {
    $statement = $this->connection->prepare(
      "SELECT COUNT(*) as total 
      FROM comments 
      JOIN users ON comments.user_id = users.id 
      JOIN posts ON comments.post_id = posts.id 
      WHERE posts.user_id = ?");

    $statement->execute([$user_id]);
    
    $result = $statement->fetch($this->connection::FETCH_ASSOC);
    return (int)$result['total'];
  }

  public function findByUserPost(int $id, int $user_id): ?comment
  {
    $statement = $this->connection->prepare(
      "SELECT comments.id, comments.date, comments.body, comments.post_id, comments.user_id
       FROM comments
       JOIN users ON comments.user_id = users.id 
       JOIN posts ON comments.post_id = posts.id 
       WHERE posts.user_id = :user_id AND comments.id = :id"
    );

    $statement->bindParam(':id', $id, $this->connection::PARAM_STR);
    $statement->bindParam(':user_id', $user_id, $this->connection::PARAM_STR);
    $statement->execute();

    try {
      if ($row = $statement->fetch()) {
        return Comment::fromArray($row);
      } else {
        return null;
      }
    } finally {
      $statement->closeCursor();
    }
  }

  public function findByIdAndUserId(int $id, int $user_id): ?Comment
  {
    $statement = $this->connection->prepare("SELECT `id`, `date`, `body`, `post_id`, `user_id` FROM `comments` WHERE `id` = ? AND comments.user_id = ?");
    $statement->execute([$id, $user_id]);

    try {
      if ($row = $statement->fetch()) {
        return Comment::fromArray($row);
      } else {
        return null;
      }
    } finally {
      $statement->closeCursor();
    }
  }
  
  public function deleteById(Comment $comment): ?Comment
  {
    try {
      $statement = $this->connection->prepare("DELETE FROM `comments` WHERE `id` = ? ");
      $statement->execute([$comment->getId()]);
      return $comment;
    } catch (\Exception $e) {
      throw $e;
    }
    
  }
  
  public function deleteByUserId(int $user_id): ?bool
  {
    try {
      $statement = $this->connection->prepare("DELETE FROM `comments` WHERE `user_id` = ? ");
      $statement->execute([$user_id]);
      return true;
    } catch (\PDOException $e) {
      return false;
    }
  }

  public function deleteByPostId(int $post_id): ?bool
  {
    try {
      $statement = $this->connection->prepare("DELETE FROM `comments` WHERE `post_id` = ? ");
      $statement->execute([$post_id]);
      return TRUE;
    } catch (\PDOException $e) {
      return FALSE;
    }
  }

  public function deleteByUserPosts(int $user_id): ?bool
  {
    try {
      $statement = $this->connection->prepare(
        "DELETE comments FROM comments 
        JOIN posts ON comments.post_id = posts.id
        WHERE posts.user_id = ?"
      );
      $statement->execute([$user_id]);
      return TRUE;
    } catch (\PDOException $e) {
      return FALSE;
    }
  }

  public function deleteAll(): void
  {
    $this->connection->exec("DELETE FROM comments");
  }
  
}
