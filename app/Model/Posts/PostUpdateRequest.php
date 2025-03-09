<?php

namespace App\Model\Posts;

use App\Exception\ValidationException;
use App\Helper\Helper;
use App\Helper\ValidationHelper;

class PostUpdateRequest
{
    private ValidationHelper $validation;

    public ?int $id = null;
    public ?string $title = null;
    public ?int $status = null;
    public ?string $body = null;
    public ?array $tags = [];
    public ?array $thumbnail = null;
    public ?int $category_id = null;
    public ?int $user_id = null;

    public function __construct()
    {
        $this->validation = new ValidationHelper();
    }

    public function validate() 
    {
        self::validateId($_POST['id'] ?? null);     
        self::validateTitle($_POST['title'] ?? null);     
        self::validateTags($_POST['tags'] ?? null);      
        self::validateCategoryId($_POST['category_id'] ?? null);             
        self::validateBody($_POST['body'] ?? null);     
        self::validateStatus($_POST['status'] ?? null);     
        self::validateThumbnail($_FILES['thumbnail'] ?? null);    
    }

    private function validateId($id)
    {
        $this->validation->rules("Post ID", $id, [
            "notnull" => true,
            "trim" => true,
            "mustnum" => true
        ]);

        $this->id = intval($this->validation->result());
    }

    private function validateTitle($title)
    {
        $this->validation->rules("Judul", $title, [
            "notnull" => true,
            "trim" => true,
            "max" => 100
        ]);

        $this->title = $this->validation->result();
    }

    private function validateTags($tags)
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
        if ( Helper::is_requestImageExist($thumbnail) && $thumbnail != null ) {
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