<?php

namespace App\Model\Users;

use App\Model\Request;

class UserDeleteRequest extends Request
{
    public ?int $currUserId = null;
    public ?int $userId = null;

    public function __construct()
    {
        parent::__construct();
    }

    public function validate(): void
    {
        self::validateUserId($_POST['user_id'] ?? null);     
    }

    private function validateUserId($userId)
    {
        $this->userId = $this->validation->rules("User ID", $userId, [
            "required" => true,
            "mustnum" => true
        ]);
    }

}