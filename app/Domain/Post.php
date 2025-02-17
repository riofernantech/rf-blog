<?php

namespace App\Domain;

class Post
{
  public int $id;
  public string $created_at;
  public string $updated_at;
  public string $title;
  public int $status;
  public string $body;
  public string $thumbnail;
  public string $slug;
  public array $tags;
  public int $category_id;
  public int $user_id;
}