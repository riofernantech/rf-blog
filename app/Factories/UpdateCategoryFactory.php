<?php

namespace App\Factories;

use App\Config\Database;
use App\Repository\UserRepository;
use App\Repository\CategoryRepository;
use App\Service\UpdateCategoryService;

class UpdateCategoryFactory
{
    public static function create(): UpdateCategoryService
    {
        $connection = Database::getConnection();
        $categoryRepository = new CategoryRepository($connection);
        $userRepository = new UserRepository($connection);
        
        return new UpdateCategoryService($categoryRepository, $userRepository);
    }
}