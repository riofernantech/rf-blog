<?php

namespace App\Model\Posts;

use App\Exception\ValidationException;
use App\Helper\Helper;
use App\Helper\ImageHelper;
use App\Model\Request;

class PostCreateRequest extends Request
{
    public ?int $userId = null;
    public ?int $categoryId = null;
    public ?string $title = null;
    public ?string $body = null;
    public ?array $thumbnail = null;
    public ?array $tags = [];

    public function __construct()
    {
        parent::__construct();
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
        $this->title = $this->validation->rules("Judul", $title, [
            "required" => true,
            "trim" => true
        ]);
    }

    private function validateTags($tags): void
    {   
        $result = $this->validation->rules("Tags", $tags, [
            "required" => false,
            "tojson" => true,
            "mustarray" => true,
            "maxarray" => 3
        ]);

        $result = $result ?? [];

        foreach ($result as $tag) 
        {
            $tagItem = $this->validation->rules("Tag", $tag, [
                "required" => true,
                "muststring" => true,
                "mustexclude" => $this->tags,
                "trim" => true,
                "max" => 10
            ]);

            array_push($this->tags, $tagItem);
        }

    }

    private function validateBody($body)
    {
        $this->body = $this->validation->rules("Konten", $body, ["required" => true]);
    }
    
    private function validateCategoryId($category_id)
    {
        $this->categoryId = $this->validation->rules("Kategori", $category_id, [
            "required" => true,
            "mustnum" => true
        ]);
    }

    private function validateThumbnail($thumbnail): void
    {
        if (!Helper::is_requestFileExist($thumbnail)) {
            $this->thumbnail = null;
            return;
        }

        $result = ImageHelper::validationImage($thumbnail);

        if (!$result['result']) {
            throw new ValidationException($result['message']);
        }

        $this->thumbnail = $thumbnail;
    }
}