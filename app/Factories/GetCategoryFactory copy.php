<?php

namespace App\Factories;

use App\Config\Database;
use App\Repository\CategoryRepository;
use App\Service\GetCategoryService;

class GetCategoryFactory
{
    public static function create(): GetCategoryService
    {
        $connection = Database::getConnection();
        $categoryRepository = new CategoryRepository($connection);
        
        return new GetCategoryService($categoryRepository);
    }
}