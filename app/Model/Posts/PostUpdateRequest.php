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
    public ?array $thumbnail = null;
    public ?int $category_id = null;
    public ?int $user_id = null;

    public function validate() 
    {
        self::validateId($_POST['id'] ?? null);     
        self::validateTitle($_POST['title'] ?? null);     
        self::validateCategoryId($_POST['category_id'] ?? null);             
        self::validateBody($_POST['body'] ?? null);     
        self::validateStatus($_POST['status'] ?? null);     
        self::validateThumbnail($_FILES['thumbnail'] ?? null);     
    }

    private function validateId($id)
    {
        if (empty($id) || trim($id) === '') {
            throw new ValidationException("ID post tidak boleh kosong");
        }

        if (!is_numeric($id) || intval($id) != $id) {
            throw new ValidationException("ID post hanya boleh angka");
        }

        $this->id = intval($id);
    }

    private function validateTitle(?string $title)
    {
        if (empty($title) || trim($title) === '') {
            throw new ValidationException("Judul tidak boleh kosong");
        }

        if (strlen($title) > 100) {
            throw new ValidationException("Judul maksimal 100 karakter");
        }

        $this->title = $title;
    }

    private function validateBody(?string $body)
    {
        if (empty($body) || trim($body) === '') {
            throw new ValidationException("Konten tidak boleh kosong");
        }
        
        $this->body = $body;
    }

    private function validateStatus($status)
    {
        if ($status === null) {
            throw new ValidationException("Status tidak boleh kosong");
        }

        if (!is_numeric($status) || ($status != 1 && $status != 0)) {
            throw new ValidationException("Status hanya boleh 1 atau 0");
        }

        $this->status = intval($status);
    }
    
    private function validateCategoryId($category_id)
    {
       
        if (empty($category_id) || trim($category_id) === '') {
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