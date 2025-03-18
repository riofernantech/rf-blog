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
  public function getTotalPosts(): int 
  {
    $statement = $this->connection->query("SELECT COUNT(*) as total FROM posts WHERE posts.status = 1");
    
    $result = $statement->fetch($this->connection::FETCH_ASSOC);
    return (int)$result['total'];
  }

  public function findAllWithPagination($request): ?array
  {
      $statement = $this->connection->prepare(
        "SELECT posts.id, posts.created_at, posts.title, posts.status, posts.thumbnail, posts.slug, posts.tags, posts.category_id, posts.user_id, category.name as category_name, category.desc as category_desc, users.name as user_name, users.avatar as user_avatar 
        FROM posts 
        JOIN category ON posts.category_id = category.id 
        JOIN users ON posts.user_id = users.id 
        WHERE posts.status = 1
        ORDER BY posts.created_at $request->order
        LIMIT :limit 
        OFFSET :offset"
      );
      
      $offset = $request->getOffset();
      
      $statement->bindParam(':limit', $request->limit, $this->connection::PARAM_INT);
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
  public function getTotalPostsCategory(string $category): int 
  {
    $statement = $this->connection->prepare(
      "SELECT COUNT(*) as total 
      FROM posts JOIN category 
      ON posts.category_id = category.id 
      WHERE category.name = ? AND posts.status = 1"
    );
    $statement->execute([$category]);
    
    $result = $statement->fetch($this->connection::FETCH_ASSOC);
    return (int)$result['total'];
  }

  public function findByCategoryWithPagination($request): ?array
  {
      $statement = $this->connection->prepare(
        "SELECT posts.id, posts.created_at, posts.title, posts.status, posts.thumbnail, posts.slug, posts.tags, posts.category_id, posts.user_id, category.name as category_name, category.desc as category_desc, users.name as user_name, users.avatar as user_avatar 
        FROM posts 
        JOIN category ON posts.category_id = category.id 
        JOIN users ON posts.user_id = users.id 
        WHERE category.name = :category AND posts.status = 1
        ORDER BY posts.created_at $request->order
        LIMIT :limit
        OFFSET :offset"
      );

      $offset = $request->getOffset();
      
      $statement->bindParam(':category', $request->category, $this->connection::PARAM_STR);
      $statement->bindParam(':limit', $request->limit, $this->connection::PARAM_INT);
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
  public function getTotalPostsSearch(string $search): int 
  {
    $statement = $this->connection->prepare(
      "SELECT COUNT(*) as total 
      FROM posts 
      JOIN category ON posts.category_id = category.id 
      JOIN users ON posts.user_id = users.id 
      WHERE posts.status = 1 AND (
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

  public function findBySearchWithPagination($request): ?array
  {
      $statement = $this->connection->prepare(
        "SELECT posts.id, posts.created_at, posts.title, posts.status, posts.thumbnail, posts.slug, posts.tags, posts.category_id, posts.user_id, category.name as category_name, category.desc as category_desc, users.name as user_name, users.avatar as user_avatar 
        FROM posts 
        JOIN category ON posts.category_id = category.id 
        JOIN users ON posts.user_id = users.id 
        WHERE posts.status = 1 AND (
          posts.title LIKE :search
          OR category.name LIKE :search
          OR users.name LIKE :search )
        ORDER BY posts.created_at $request->order
        LIMIT :limit
        OFFSET :offset"
      );
      
      $offset = $request->getOffset();
      $searchWildcard = "%$request->search%"; 

      $statement->bindParam(':search', $searchWildcard, $this->connection::PARAM_STR);
      $statement->bindParam(':limit', $request->limit, $this->connection::PARAM_INT);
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
  public function getTotalPostsUser(int $user_id, int $status): int 
  {
    $statement = $this->connection->prepare("SELECT COUNT(*) as total FROM posts WHERE posts.user_id = ? AND posts.status = ?");
    $statement->execute([$user_id, $status]);
    
    $result = $statement->fetch($this->connection::FETCH_ASSOC);
    return (int)$result['total'];
  }
  
  public function findByUserIdWithPagination($request): ?array
  {
    $statement = $this->connection->prepare(
      "SELECT posts.id, posts.created_at, posts.title, posts.status, posts.thumbnail, posts.slug, posts.tags, posts.category_id, posts.user_id, category.name as category_name 
      FROM posts
      JOIN category ON posts.category_id = category.id 
      WHERE posts.user_id = :user_id 
      AND posts.status = :status
      ORDER BY posts.created_at $request->order
      LIMIT :limit
      OFFSET :offset"
    );

    $offset = $request->getOffset();
    
    $statement->bindParam(':user_id', $request->user_id, $this->connection::PARAM_INT);
    $statement->bindParam(':status', $request->status, $this->connection::PARAM_STR);
    $statement->bindParam(':limit', $request->limit, $this->connection::PARAM_INT);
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
      "SELECT posts.id, posts.created_at, posts.title, posts.status, posts.thumbnail, posts.slug, posts.tags, posts.category_id, posts.user_id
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
        $post = new Post();
        $post->id = $row['id'];
        $post->created_at = $row['created_at'];
        $post->updated_at = $row['updated_at'];
        $post->title = $row['title'];
        $post->status = $row['status'];
        $post->body = $row['body'];
        $post->thumbnail = $row['thumbnail'];
        $post->slug = $row['slug'];
        $post->tags = json_decode($row['tags']);
        $post->category_id = $row['category_id'];
        $post->user_id = $row['user_id'];
        return $post;
      } else {
        return null;
      }
    } finally {
      $statement->closeCursor();
    }
  }

  public function findByIdAndSlug(int $id, string $slug, $relation = TRUE): ?array
  {
    $statement = $this->connection->prepare("SELECT posts.id, posts.created_at, posts.updated_at, posts.title, posts.status, posts.body, posts.thumbnail, posts.slug, posts.tags, posts.category_id, posts.user_id, category.name as category_name, category.desc as category_desc, users.name as user_name, users.avatar as user_avatar FROM posts JOIN category ON posts.category_id = category.id JOIN users ON posts.user_id = users.id WHERE posts.id = ? AND slug LIKE ?");
    if ($relation == FALSE) {
      $statement = $this->connection->prepare("SELECT * FROM posts WHERE id = ? AND slug = ?");
    }
    $statement->execute([$id, "%$slug%"]);

    try {
      if ($row = $statement->fetch($this->connection::FETCH_ASSOC)) {
        $post = $row;
        return $post;
      } else {
        return null;
      }
    } finally {
      $statement->closeCursor();
    }
  }
  
  public function save(Post $post): Post
  {
    $statement = $this->connection->prepare("INSERT INTO posts(created_at, updated_at, title, status, body, thumbnail, slug, tags, category_id, user_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $statement->execute([
      $post->created_at, 
      $post->updated_at, 
      $post->title, 
      $post->status, 
      $post->body, 
      $post->thumbnail, 
      $post->slug, 
      json_encode($post->tags), 
      $post->category_id, 
      $post->user_id
    ]);
    return $post;
  }
  
  public function update(Post $post): Post 
  {
    try {
        $statement = $this->connection->prepare("UPDATE posts SET created_at = ?, updated_at = ?, title = ?, status = ?, body = ?, thumbnail = ?, slug = ?, tags = ?, category_id = ? WHERE posts.id = ? AND posts.user_id = ?");
        $statement->execute([
          $post->created_at, 
          $post->updated_at, 
          $post->title, 
          $post->status, 
          $post->body, 
          $post->thumbnail, 
          $post->slug, 
          json_encode($post->tags),
          $post->category_id, 
          $post->id,
          $post->user_id
        ]);
        return $post;
    } catch (Exception $e) {
      throw $e;
    }
  }
  
  public function updateStatus(Post $post): Post 
  {
    try {
        $statement = $this->connection->prepare("UPDATE posts SET status = ? WHERE posts.id = ? AND posts.user_id = ?");
        $statement->execute([
          $post->status, 
          $post->id,
          $post->user_id
        ]);
        return $post;
    } catch (Exception $e) {
      throw $e;
    }
  }
  
  public function deleteByIdAndUserId(Post $post): ?Post
  {
    try {
      $statement = $this->connection->prepare("DELETE FROM posts WHERE id = ? AND user_id = ?");
      $statement->execute([$post->id, $post->user_id]);
      return $post;
    } catch(\Exception $e) {
      throw $e;
    }
  }

  public function deleteByUserId(int $user_id): ?array
  {
    try {
      $statement = $this->connection->prepare("DELETE FROM posts WHERE user_id = ?");
      $statement->execute([$user_id]);
      return true;
    } catch(\Exception $e) {
      throw $e;
    }
  }
  
}
