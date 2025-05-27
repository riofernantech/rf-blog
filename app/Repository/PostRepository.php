<?php

namespace App\Repository;

use App\Domain\Post;

class PostRepository
{
  private \PDO $connection;

  public function __construct(\PDO $connection)
  {
    $this->connection = $connection;
  }
  
  // find all posts with pagination 
  public function getTotal(): int 
  {
    $statement = $this->connection->query("SELECT COUNT(*) as total FROM posts WHERE posts.is_published = 1");
    
    $statement->execute();

    $result = $statement->fetch($this->connection::FETCH_ASSOC);
    return (int)$result['total'];
  }

  public function findAllPaginated(int $limit, int $offset, string $order): ?array
  {
      $statement = $this->connection->prepare(
        "SELECT 
          posts.id,
          posts.user_id,
          posts.category_id,
          posts.title,
          posts.thumbnail,
          posts.slug,
          posts.tags,
          posts.is_draft,
          posts.is_published,
          posts.is_approved,
          posts.created_at,
          posts.updated_at,
          category.name AS category_name, 
          category.desc AS category_desc, 
          users.name AS user_name, 
          users.avatar AS user_avatar 
        FROM posts 
        JOIN category ON posts.category_id = category.id 
        JOIN users ON posts.user_id = users.id 
        WHERE posts.is_published = 1
        ORDER BY posts.created_at $order
        LIMIT :limit 
        OFFSET :offset"
      );
      
      $statement->bindParam(':limit', $limit, $this->connection::PARAM_INT);
      $statement->bindParam(':offset', $offset, $this->connection::PARAM_INT);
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

  public function getTotalByReqPublish(): int 
  {
    $statement = $this->connection->prepare(
      "SELECT COUNT(*) as total FROM posts WHERE posts.is_draft = 0 AND posts.is_published = 0"
    );

    $statement->execute();
    
    $result = $statement->fetch($this->connection::FETCH_ASSOC);
    return (int)$result['total'];
  }
  
  public function findByReqPublishPaginated(
    int $limit, 
    int $offset, 
    string $order
  ): ?array
  {
    $statement = $this->connection->prepare(
      "SELECT 
        posts.id,
        posts.user_id,
        posts.category_id,
        posts.title,
        posts.thumbnail,
        posts.slug,
        posts.tags,
        posts.is_draft,
        posts.is_published,
        posts.is_approved,
        posts.created_at,
        posts.updated_at,
        category.name AS category_name, 
        category.desc AS category_desc, 
        users.name AS user_name, 
        users.avatar AS user_avatar 
      FROM posts
      JOIN category ON posts.category_id = category.id 
      JOIN users ON posts.user_id = users.id 
      WHERE posts.is_published = 0 
        AND posts.is_draft = 0
      ORDER BY posts.created_at $order
      LIMIT :limit
      OFFSET :offset"
    );

    $statement->bindParam(':limit', $limit, $this->connection::PARAM_INT);
    $statement->bindParam(':offset', $offset, $this->connection::PARAM_INT);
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
  
  // find all posts category with pagination 
  public function getTotalByCategory(string $category): int 
  {
    $statement = $this->connection->prepare(
      "SELECT COUNT(*) as total 
      FROM posts JOIN category 
      ON posts.category_id = category.id 
      WHERE category.name = ? AND posts.is_published = 1"
    );
    $statement->execute([$category]);
    
    $result = $statement->fetch($this->connection::FETCH_ASSOC);
    return (int)$result['total'];
  }

  public function findByCategoryPaginated(
    int $limit, 
    int $offset, 
    string $category, 
    string $order
  ): ?array
  {
      $statement = $this->connection->prepare(
        "SELECT 
          posts.id,
          posts.user_id,
          posts.category_id,
          posts.title,
          posts.thumbnail,
          posts.slug,
          posts.tags,
          posts.is_draft,
          posts.is_published,
          posts.is_approved,
          posts.created_at,
          posts.updated_at, 
          category.name AS category_name, 
          category.desc AS category_desc, 
          users.name AS user_name, 
          users.avatar AS user_avatar 
        FROM posts 
        JOIN category ON posts.category_id = category.id 
        JOIN users ON posts.user_id = users.id 
        WHERE category.name = :category AND posts.is_published = 1
        ORDER BY posts.created_at $order
        LIMIT :limit
        OFFSET :offset"
      );
      
      $statement->bindParam(':category', $category, $this->connection::PARAM_STR);
      $statement->bindParam(':limit', $limit, $this->connection::PARAM_INT);
      $statement->bindParam(':offset', $offset, $this->connection::PARAM_INT);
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
  
  // find all posts search with pagination 
  public function getTotalBySearch(string $search): int 
  {
    $statement = $this->connection->prepare(
      "SELECT COUNT(*) as total 
      FROM posts 
      JOIN category ON posts.category_id = category.id 
      JOIN users ON posts.user_id = users.id 
      WHERE posts.is_published = 1 AND (
        posts.title LIKE :search
        OR category.name LIKE :search
        OR users.name LIKE :search
      )"
    );
    
    $searchWildcard = "%$search%"; 
    $statement->bindParam(':search', $searchWildcard, $this->connection::PARAM_STR);
    $statement->execute();
    
    $result = $statement->fetch($this->connection::FETCH_ASSOC);
    return (int)$result['total'];
  }

  public function findBySearchPaginated(
    int $limit, 
    int $offset, 
    string $search, 
    string $order
  ): ?array
  {
      $statement = $this->connection->prepare(
        "SELECT 
          posts.id,
          posts.user_id,
          posts.category_id,
          posts.title,
          posts.thumbnail,
          posts.slug,
          posts.tags,
          posts.is_draft,
          posts.is_published,
          posts.is_approved,
          posts.created_at,
          posts.updated_at, 
          category.name AS category_name, 
          category.desc AS category_desc, 
          users.name AS user_name, 
          users.avatar AS user_avatar 
        FROM posts 
        JOIN category ON posts.category_id = category.id 
        JOIN users ON posts.user_id = users.id 
        WHERE posts.is_published = 1 AND (
          posts.title LIKE :search
          OR category.name LIKE :search
          OR users.name LIKE :search )
        ORDER BY posts.created_at $order
        LIMIT :limit
        OFFSET :offset"
      );
      
      $searchWildcard = "%$search%"; 

      $statement->bindParam(':search', $searchWildcard, $this->connection::PARAM_STR);
      $statement->bindParam(':limit', $limit, $this->connection::PARAM_INT);
      $statement->bindParam(':offset', $offset, $this->connection::PARAM_INT);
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
  
  // find all posts user with pagination 
  public function getTotalByUser(int $user_id, int $is_draft, int $is_published): int 
  {
    $statement = $this->connection->prepare(
      "SELECT COUNT(*) as total FROM posts 
      WHERE posts.user_id = ? AND posts.is_draft = ? AND posts.is_published = ?"
    );
    $statement->execute([$user_id, $is_draft, $is_published]);
    
    $result = $statement->fetch($this->connection::FETCH_ASSOC);
    return (int)$result['total'];
  }
  
  public function findByUserPaginated(
    int $limit, 
    int $offset, 
    int $user_id,
    int $is_draft,
    int $is_published,
    string $order
  ): ?array
  {
    $statement = $this->connection->prepare(
      "SELECT 
        posts.id,
        posts.user_id,
        posts.category_id,
        posts.title,
        posts.thumbnail,
        posts.slug,
        posts.tags,
        posts.is_draft,
        posts.is_published,
        posts.is_approved,
        posts.created_at,
        posts.updated_at, 
        category.name as category_name,
        post_message.body as post_message
      FROM posts
      JOIN category ON posts.category_id = category.id
      LEFT JOIN post_message ON posts.id = post_message.post_id
      WHERE posts.user_id = :user_id 
        AND posts.is_published = :is_published 
        AND posts.is_draft = :is_draft
      ORDER BY posts.created_at $order
      LIMIT :limit
      OFFSET :offset"
    );
    
    $statement->bindParam(':user_id', $user_id, $this->connection::PARAM_INT);
    $statement->bindParam(':is_published', $is_published, $this->connection::PARAM_INT);
    $statement->bindParam(':is_draft', $is_draft, $this->connection::PARAM_INT);
    $statement->bindParam(':limit', $limit, $this->connection::PARAM_INT);
    $statement->bindParam(':offset', $offset, $this->connection::PARAM_INT);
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

  public function findByUserId(int $user_id): ?array
  {
    $statement = $this->connection->prepare(
      "SELECT *
      FROM posts
      WHERE posts.user_id = :user_id"
    );
    
    $statement->bindParam(':user_id', $user_id, $this->connection::PARAM_INT);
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

  public function findByIdAndUserId(int $id, int $user_id): ?Post
  {
    $statement = $this->connection->prepare("SELECT * FROM posts WHERE posts.id = ? AND posts.user_id = ?");
    $statement->execute([$id, $user_id]);
    
    try {
      if ($row = $statement->fetch()) {
        return Post::fromArray($row);
      } else {
        return null;
      }
    } finally {
      $statement->closeCursor();
    }
  }

  public function findBySlug(string $slug): ?Post
  {
    $statement = $this->connection->prepare("SELECT * FROM posts WHERE posts.slug = ?");
    $statement->execute([$slug]);
    
    try {
      if ($row = $statement->fetch()) {
        return Post::fromArray($row);
      } else {
        return null;
      }
    } finally {
      $statement->closeCursor();
    }
  }

  public function findById(int $id): ?Post
  {
    $statement = $this->connection->prepare("SELECT * FROM posts WHERE posts.id = ?");
    $statement->execute([$id]);
    
    try {
      if ($row = $statement->fetch()) {
        return Post::fromArray($row);
      } else {
        return null;
      }
    } finally {
      $statement->closeCursor();
    }
  }

  public function findByIdAndSlug(int $id, string $slug, $include = true): ?array
  {
    $statement = $this->connection->prepare(
      "SELECT posts.*,
        category.name AS category_name, 
        category.desc AS category_desc,
        users.name AS user_name, 
        users.avatar AS user_avatar
       FROM posts 
       JOIN category ON posts.category_id = category.id 
       JOIN users ON posts.user_id = users.id 
       WHERE posts.id = ? AND slug LIKE ?"
      );

    if (!$include) {
      $statement = $this->connection->prepare(
        "SELECT * FROM posts WHERE id = ? AND slug = ?" 
      );
    }

    $statement->execute([$id, "%$slug%"]);

    try {
      if ($row = $statement->fetch($this->connection::FETCH_ASSOC)) {
        return $row;
      } else {
        return null;
      }
    } finally {
      $statement->closeCursor();
    }
  }
  
  public function save(Post $post): Post
  {
    $statement = $this->connection->prepare(
      "INSERT INTO posts(user_id, category_id, title, body, thumbnail, slug, tags, is_draft, is_published, is_approved, created_at, updated_at) 
      VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );
    
    $statement->execute([
      $post->getUserId(), 
      $post->getCategoryId(), 
      $post->getTitle(), 
      $post->getBody(), 
      $post->getThumbnail(), 
      $post->getSlug(),
      json_encode($post->getTags()), 
      $post->isDraft(), 
      $post->isPublished(),
      $post->isApproved(),
      $post->getCreatedAt(),
      $post->getUpdatedAt()
    ]);
    return $post;
  }
  
  public function update(Post $post): Post 
  {
    try {
        $statement = $this->connection->prepare(
          "UPDATE posts
           SET category_id = ?, title = ?, body = ?, thumbnail = ?, slug = ?, tags = ?, is_draft = ?, is_published = ?, is_approved = ?, created_at = ?, updated_at = ?
           WHERE posts.id = ?
           AND posts.user_id = ?"
        );

        $statement->execute([
          $post->getCategoryId(), 
          $post->getTitle(), 
          $post->getBody(), 
          $post->getThumbnail(), 
          $post->getSlug(),
          json_encode($post->getTags()), 
          $post->isDraft(), 
          $post->isPublished(),
          $post->isApproved(),
          $post->getCreatedAt(),
          $post->getUpdatedAt(),
          $post->getId(),
          $post->getUserId()
        ]);
        return $post;
    } catch (\PDOException $e) {
      throw $e;
    }
  }
  
  public function updatePublish(Post $post): Post 
  {
    try {
        $statement = $this->connection->prepare(
          "UPDATE posts SET is_draft = ?, is_published = ?, is_approved = ? 
           WHERE posts.id = ? AND posts.user_id = ?"
        );
        $statement->execute([
          $post->isDraft(), 
          $post->isPublished(),
          $post->isApproved(),
          $post->getId(),
          $post->getUserId()
        ]);
        return $post;
    } catch (\Exception $e) {
      throw $e;
    }
  }

  public function updateApproval(Post $post): Post 
  {
    try {
        $statement = $this->connection->prepare(
          "UPDATE posts SET is_approved = ? WHERE posts.id = ? AND posts.user_id = ?"
        );
        $statement->execute([
          $post->isApproved(), 
          $post->getId(),
          $post->getUserId()
        ]);
        return $post;
    } catch (\Exception $e) {
      throw $e;
    }
  }
  
  public function deleteByIdAndUserId(Post $post): ?Post
  {
    try {
      $statement = $this->connection->prepare("DELETE FROM posts WHERE id = ? AND user_id = ?");
      $statement->execute([$post->getId(), $post->getUserId()]);
      return $post;
    } catch(\Exception $e) {
      throw $e;
    }
  }

  public function deleteByUserId(int $user_id): ?bool
  {
    try {
      $statement = $this->connection->prepare("DELETE FROM posts WHERE user_id = ?");
      $statement->execute([$user_id]);
      return true;
    } catch(\Exception $e) {
      throw $e;
    }
  }

  public function deleteAll(): void
  {
    $this->connection->exec("DELETE FROM posts");
  }
  
}
