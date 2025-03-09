<?php

namespace App\Model\Posts;

use App\Exception\ValidationException;
use App\Helper\Helper;
use App\Helper\ValidationHelper;

class PostAddRequest
{
    private ValidationHelper $validation;

    public ?string $title = null;
    public ?string $body = null;
    public ?int $status = null;
    public ?array $thumbnail = null;
    public ?array $tags = [];
    public ?int $category_id = null;
    public ?int $user_id = null;

    public function __construct()
    {
        $this->validation = new ValidationHelper();
    }

    /**
     * @throws ValidationException
     */
    public function validate(): void
    {
        self::validateTags($_POST['tags'] ?? null);     
        self::validateTitle($_POST['title'] ?? null);     
        self::validateBody($_POST['body'] ?? null);
        self::validateStatus($_POST['status'] ?? null);     
        self::validateCategoryId($_POST['category_id'] ?? null);             
        self::validateThumbnail($_FILES['thumbnail'] ?? null);     
    }

    private function validateTitle($title): void
    {
        $this->validation->rules("Judul", $title, [
            "notnull" => true,
            "trim" => true,
            "max" => 100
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

    private function validateStatus($status)
    {   
        $this->validation->rules("Status", $status, [
            "notnull" => true,
            "mustinclude" => [0, 1]
        ]);

        $this->status = intval($this->validation->result());
    }
    
    private function validateCategoryId($category_id)
    {
        $this->validation->rules("Kategori", $category_id, [
            "notnull" => true,
            "mustnum" => true
        ]);

        $this->category_id = intval($this->validation->result());
    }

    private function validateThumbnail($thumbnail)
    {
        // if thumb is send
        if ( Helper::is_requestImageExist($thumbnail) && !is_null($thumbnail) ) {
             $result = Helper::imageUploadValidation($thumbnail);
            if ($result["result"] == FALSE) {
                throw new ValidationException($result["message"]);
            } elseif ($result["result"] == TRUE) {
                $this->thumbnail = $thumbnail;
            }
        } else {
            $this->thumbnail = null;
        }

    }
}