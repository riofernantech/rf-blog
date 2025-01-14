<?php

namespace App\Model\Posts;

use App\Exception\ValidationException;
use App\Helper\Helper;

class PostDeleteRequest
{
    public ?int $id = null;
    public ?int $user_id = null;

    public function validate() 
    {
        self::validateId($_POST['id'] ?? null);     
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

}