<?php

namespace App\Factories;

use App\Config\Database;
use App\Repository\PostRepository;
use App\Service\CreatePostService;
use App\Repository\CategoryRepository;

class CreatePostFactory
{
    public static function create(): CreatePostService
    {
        $connection = Database::getConnection();
        $postRepository = new PostRepository($connection);
        $categoryRepository = new CategoryRepository($connection);
        
        return new CreatePostService($postRepository, $categoryRepository);
    }
}