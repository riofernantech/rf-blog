<?php

namespace App\Model\Posts;

use App\Exception\ValidationException;
use App\Helper\Helper;
use App\Helper\ImageHelper;
use App\Helper\ValidationHelper;

class PostCreateRequest
{
    private ValidationHelper $validation;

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

    /**
     * @throws ValidationException
     */
    public function validate(): void
    {
        self::validateCategoryId($_POST['category_id'] ?? null);             
        self::validateTitle($_POST['title'] ?? null);     
        self::validateBody($_POST['body'] ?? null);
        self::validateTags($_POST['tags'] ?? null);  
        self::validateThumbnail($_FILES['thumbnail'] ?? null);     
    }

    private function validateTitle($title): void
    {
        $this->validation->rules("Judul", $title, [
            "required" => true,
            "trim" => true
        ]);

        $this->title = $this->validation->result();
    }

    private function validateTags($tags): void
    {   
        $this->validation->rules("Tags", $tags, [
            "required" => false,
            "tojson" => true,
            "mustarray" => true,
            "maxarray" => 3
        ]);

        $result = $this->validation->result() ? $this->validation->result() : [];

        foreach ($result as $tag) 
        {
            $this->validation->rules("Tag", $tag, [
                "required" => true,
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
        $this->validation->rules("Konten", $body, ["required" => true]);
        $this->body = $this->validation->result();
    }
    
    private function validateCategoryId($category_id)
    {
        $this->validation->rules("Kategori", $category_id, [
            "required" => true,
            "mustnum" => true
        ]);

        $this->categoryId = intval($this->validation->result());
    }

    private function validateThumbnail($thumbnail)
    {
        if ( Helper::is_requestFileExist($thumbnail) && !is_null($thumbnail) ) {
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