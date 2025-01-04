<?php

namespace App\Domain;

class Post
{
  public int $id;
  public string $date;
  public string $title;
  public int $status;
  public string $body;
  public string $thumbnail;
  public string $slug;
  public int $category_id;
  public int $user_id;
}