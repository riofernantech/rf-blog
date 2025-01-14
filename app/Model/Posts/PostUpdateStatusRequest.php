<?php

namespace App\Model\Posts;

use App\Exception\ValidationException;
use App\Helper\Helper;

class PostUpdateStatusRequest
{
    public ?int $user_id = null;
    public ?int $id = null;
    public ?int $status = null;

    public function validate() 
    {
        self::validateId($_POST['id'] ?? null);     
        self::validateStatus($_POST['status'] ?? null);     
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
}