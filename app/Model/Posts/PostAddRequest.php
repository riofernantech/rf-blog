<?php

namespace App\Model\Posts;

class PostAddRequest
{
    public ?string $title = null;
    public ?string $body = null;
    public ?int $status = null;
    public ?array $thumbnail = null;
    public ?int $category_id = null;
    public ?int $user_id = null;
    
    private function validateInit() 
    {
      return [
        "title" => [
          "value" => $this->title,
          "rules" => ["notnull", "max = 20"]
        ],
        "body" => [
          "value" => $this->body,
          "rules" => ["notnull"]
        ],
        "status" => [
          "value" => $this->status,
          "rules" => ["notnull", "enum = 0/1"]
        ],
        "thumbnail" => [
          "value" => $this->title,
          "rules" => ["image"]
        ],
        "category_id" => [
          "value" => $this->category_id,
          "rules" => ["notnull"]
        ],
        "user_id" => [
          "value" => $this->user_id,
          "rules" => ["notnull"]
        ],
      ];
    }
    
    private function validated()
    {
      $this->requestValidation(self::validateInit());
    }
}