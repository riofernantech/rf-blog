<?php

namespace App\Factories;

use App\Config\Database;
use App\Repository\PostRepository;
use App\Repository\CategoryRepository;
use App\Service\UpdatePostService;

class UpdatePostFactory
{
    public static function create(): UpdatePostService
    {
        $connection = Database::getConnection();
        $postRepository = new PostRepository($connection);
        $categoryRepository = new CategoryRepository($connection);
        
        return new UpdatePostService($postRepository, $categoryRepository);
    }
}