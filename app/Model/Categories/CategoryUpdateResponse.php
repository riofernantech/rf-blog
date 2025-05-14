<?php

namespace App\Model\Categories;

use App\Domain\Category;
use App\Model\Response;

class CategoryUpdateResponse extends Response
{
    public Category $category;

    public function __construct(Category $category, ?string $message = null, int $code = 200)
    {
        $this->category = $category;
        $this->setMessage($message);
        $this->setCode($code);
    }

    public function toArray(): array
    {
        return [
            "id" => $this->category->getId(),
            "name" => $this->category->getName(),  
            "desc" => $this->category->getDesc()   
        ];
    }
}