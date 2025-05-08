<?php

namespace App\Model\Categories;

use App\Model\Request;

class CategoryUpdateRequest extends Request
{
    public ?int $userId = null;
    public ?int $categoryId = null;
    public ?string $name = null;
    public ?string $desc = null;

    public function __construct()
    {
        parent::__construct();
    }

    public function validate(): void
    {  
        self::validateCategoryId($_POST['category_id'] ?? null);   
        self::validateName($_POST['name'] ?? null);   
        self::validateDesc($_POST['desc'] ?? null);             
    }

    public function validateCategoryId($categoryId): void
    {
        $this->categoryId = $this->validation->rules("ID Kategori", $categoryId, [ "required" => true, "mustnum" => true ]);
    }
 
    private function validateName($name): void
    {
        $this->name = $this->validation->rules("Kategori", $name, [ "required" => true ]);
    }

    private function validateDesc($desc): void
    {
        $this->desc = $this->validation->rules("Deskripsi", $desc, [ "required" => true, "mustnum" => true ]);
    }
}