<?php

namespace App\Model\Comments;

use App\Exception\ValidationException;
use App\Helper\Helper;

class CommentAddRequest
{
    public ?string $body = null;
    public ?int $post_id = null;
    public ?int $user_id = null;

    public function validate(): void
    {  
        self::validateBody($_POST['body'] ?? null);   
        self::validateId($_POST['post_id'] ?? null);             
    }

    private function validateBody(?string $body)
    {
        if (empty($body) || trim($body) === '') {
            throw new ValidationException("Komen tidak boleh kosong");
        }

        if (strlen($body) > 100) {
            throw new ValidationException("Komen maksimal 100 karakter");
        }
        
        $this->body = $body;
    }

    private function validateId($post_id)
    {
        if (empty($post_id) || trim($post_id) === '') {
            throw new ValidationException("ID post tidak boleh kosong");
        }

        if (!is_numeric($post_id) || intval($post_id) != $post_id) {
            throw new ValidationException("ID post hanya boleh angka");
        }

        $this->post_id = intval($post_id);
    }
}