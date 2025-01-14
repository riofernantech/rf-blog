<?php

namespace App\Model\Comments;

use App\Exception\ValidationException;
use App\Helper\Helper;

class CommentDeleteRequest
{
    public ?int $id = null;
    public ?int $user_id = null;

    public function validate(): void
    {
        self::validateId($_POST['id'] ?? null);             
    }

    private function validateId($id)
    {
        if (empty($id) || trim($id) === '') {
            throw new ValidationException("ID komen tidak boleh kosong");
        }

        if (!is_numeric($id) || intval($id) != $id) {
            throw new ValidationException("ID komen hanya boleh angka");
        }

        $this->id = intval($id);
    }
}