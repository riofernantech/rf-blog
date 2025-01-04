<?php

namespace App\Domain;

class Comment
{
  public int $id;
  public string $date;
  public string $body;
  public int $post_id;
  public int $user_id;
}