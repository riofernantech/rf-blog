<?php

namespace App\Model\Posts;

use App\Helper\Helper;
use App\Helper\ImageHelper;
use App\Helper\ValidationHelper;
use App\Exception\ValidationException;

class PostUpdateRequest
{
    private ValidationHelper $validation;

    public ?int $postId = null;
    public ?int $userId = null;
    public ?int $categoryId = null;
    public ?string $title = null;
    public ?string $body = null;
    public ?array $thumbnail = null;
    public ?array $tags = [];

    public function __construct()
    {
        $this->validation = new ValidationHelper();
    }

    public function validate(): void
    {
        self::validateCategoryId($_POST['category_id'] ?? null);             
        self::validateTitle($_POST['title'] ?? null);     
        self::validateBody($_POST['body'] ?? null);
        self::validateTags($_POST['tags'] ?? null);  
        self::validateThumbnail($_FILES['thumbnail'] ?? null);     
    }

    private function validateId($postId)
    {
        $this->validation->rules("Post ID", $postId, [
            "notnull" => true,
            "mustnum" => true
        ]);

        $this->postId = intval($this->validation->result());
    }

    private function validateTitle($title): void
    {
        $this->validation->rules("Judul", $title, [
            "notnull" => true,
            "trim" => true
        ]);

        $this->title = $this->validation->result();
    }

    private function validateTags($tags): void
    {   
        $this->validation->rules("Tags", $tags, [
            "notnull" => false,
            "tojson" => true,
            "mustarray" => true,
            "maxarray" => 3
        ]);

        $result = $this->validation->result() ? $this->validation->result() : [];

        foreach ($result as $tag) 
        {
            $this->validation->rules("Tag", $tag, [
                "notnull" => true,
                "muststring" => true,
                "mustexclude" => $this->tags,
                "trim" => true,
                "max" => 10
            ]);

            array_push($this->tags, $tag);
        }

    }

    private function validateBody($body)
    {
        $this->validation->rules("Konten", $body, ["notnull" => true]);
        $this->body = $this->validation->result();
    }
    
    private function validateCategoryId($categoryId)
    {
        $this->validation->rules("Kategori", $categoryId, [
            "notnull" => true,
            "mustnum" => true
        ]);

        $this->categoryId = intval($this->validation->result());
    }

    private function validateThumbnail($thumbnail)
    {
        if ( Helper::is_requestFileExist($thumbnail) && $thumbnail != null ) {
             $result = ImageHelper::validationImage($thumbnail);
            if ($result["result"] == false) {
                throw new ValidationException($result["message"]);
            } elseif ($result["result"] == true) {
                $this->thumbnail = $thumbnail;
            }
        } else {
            $this->thumbnail = null;
        }

    }
}