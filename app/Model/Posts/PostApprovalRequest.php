<?php

namespace App\Model\Posts;

use App\Model\Request;

class PostApprovalRequest extends Request
{
    public ?int $userId = null;
    public ?int $postId = null;
    public ?string $message = null;
    public ?string $approval = null;

    public function __construct()
    {
        parent::__construct();
    }

    public function validate(): void 
    {   
        self::validatePostId($_POST['post_id'] ?? null);     
        self::validateMessage($_POST['message'] ?? null);     
        self::validateApproval($_POST['approval'] ?? null);     
    }

    private function validatePostId($id)
    {
        $this->postId = $this->validation->rules("Post ID", $id, [
            "required" => true,
            "mustnum" => true
        ]);
    }

    private function validateApproval($approval)
    {
        $this->approval = $this->validation->rules("Approval", $approval, [
            "required" => true,
            "mustinclude" => ["approve", "reject"]
        ]);
    }

    private function validateMessage($message)
    {
        $this->message = $this->validation->rules("Message", $message, [
            "required" => true,
            "max" => 250
        ]);
    }

}