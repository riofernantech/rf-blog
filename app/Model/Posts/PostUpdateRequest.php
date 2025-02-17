<?php

namespace App\Model\Posts;

use App\Exception\ValidationException;
use App\Helper\Helper;

class PostUpdateRequest
{
    public ?int $id = null;
    public ?string $title = null;
    public ?int $status = null;
    public ?string $body = null;
    public ?array $tags = [];
    public ?array $thumbnail = null;
    public ?int $category_id = null;
    public ?int $user_id = null;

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
        if (!is_string($id)) {
            throw new ValidationException("Parameter id tidak valid");
        }

        if (is_null($id) || empty($id) || trim($id) === '') {
            throw new ValidationException("ID post tidak boleh kosong");
        }

        if (!is_numeric($id) || intval($id) != $id) {
            throw new ValidationException("ID post hanya boleh angka");
        }

        $this->id = intval($id);
    }

    private function validateTitle($title)
    {
        if (!is_string($title)) {
            throw new ValidationException("Parameter judul tidak valid");
        }

        if (is_null($title) || empty($title) || trim($title) === '') {
            throw new ValidationException("Judul tidak boleh kosong");
        }

        if (strlen($title) > 100) {
            throw new ValidationException("Judul maksimal 100 karakter");
        }

        $this->title = $title;
    }

    private function validateTags($tags): void
    {   
        if (is_null($tags)) {
            $this->tags = $tags;
            return;
        }

        if (!is_string($tags)) {
            throw new ValidationException("Parameter tags tidak valid");
        }

        if (is_string($tags)) {
            $tags = json_decode($tags, true);
        }
        
        if (!is_array($tags)) {
            throw new ValidationException("Tags harus berbentuk array");
        }
        
        if (count($tags) > 3) {
            throw new ValidationException("Tag maksimal tiga.");
        }
        
        foreach ($tags as $tag) 
        {
            if (!is_string($tag) || is_numeric($tag)) {
                throw new ValidationException("Setiap tag harus berupa string");
            }
            
            if (in_array($tag, $this->tags)) {
                throw new ValidationException("Tag tidak boleh duplikat");
            }
    
            if (trim($tag) === '') {
                throw new ValidationException("Tag tidak boleh hanya berisi spasi");
            }
    
            if (strlen($tag) > 10) {
                throw new ValidationException("Setiap tag maksimal 10 karakter");
            }

            array_push($this->tags, $tag);
        }

    }

    private function validateBody($body)
    {
        if (!is_string($body)) {
            throw new ValidationException("Parameter body tidak valid");
        }

        if (is_null($body) || empty($body) || trim($body) === '') {
            throw new ValidationException("Konten tidak boleh kosong");
        }
        
        $this->body = $body;
    }

    private function validateStatus($status)
    {
        if (!is_string($status)) {
            throw new ValidationException("Parameter status tidak valid");
        }

        if (is_null($status)) {
            throw new ValidationException("Status tidak boleh kosong");
        }

        if (!is_numeric($status) || ($status != 1 && $status != 0)) {
            throw new ValidationException("Status hanya boleh 1 atau 0");
        }

        $this->status = intval($status);
    }
    
    private function validateCategoryId($category_id)
    {
        if (!is_string($category_id)) {
            throw new ValidationException("Parameter kategori tidak valid");
        }
       
        if (is_null($category_id) || empty($category_id) || trim($category_id) === '') {
            throw new ValidationException("Kategori tidak boleh kosong");
        }

        if (!is_numeric($category_id) || intval($category_id) != $category_id) {
            throw new ValidationException("Kategori hanya boleh angka");
        }

        $this->category_id = intval($category_id);
    }

    private function validateThumbnail(?array $thumbnail)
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