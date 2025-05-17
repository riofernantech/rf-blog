<?php

namespace App\Factories;

use App\Config\Database;
use App\Repository\UserRepository;
use App\Repository\CategoryRepository;
use App\Service\CreateCategoryService;

class CreateCategoryFactory
{
    public static function create(): CreateCategoryService
    {
        $connection = Database::getConnection();
        $categoryRepository = new CategoryRepository($connection);
        $userRepository = new UserRepository($connection);
        
        return new CreateCategoryService($categoryRepository, $userRepository);
    }
}