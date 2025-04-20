<?php

namespace App\Model\Posts;

use App\Helper\ValidationHelper;

class PostApprovalRequest
{
    private ValidationHelper $validation;

    public ?int $userId = null;
    public ?int $postId = null;
    public ?string $message = null;
    public ?string $approval = null;

    public function __construct()
    {
        $this->validation = new ValidationHelper();
    }

    public function validate() 
    {   
        self::validatePostId($_POST['post_id'] ?? null);     
        self::validateMessage($_POST['message'] ?? null);     
        self::validateApproval($_POST['approval'] ?? null);     
    }

    private function validatePostId($id)
    {
        $this->validation->rules("Post ID", $id, [
            "required" => true,
            "mustnum" => true
        ]);

        $this->postId = intval($this->validation->result());
    }

    private function validateApproval($approval)
    {
        $this->validation->rules("Approval", $approval, [
            "required" => true,
            "mustinclude" => ["approve", "reject"]
        ]);

        $this->approval = $this->validation->result();
    }

    private function validateMessage($message)
    {
        $this->validation->rules("Message", $message, [
            "required" => true,
            "max" => 250
        ]);

        $this->message = $this->validation->result();
    }

}