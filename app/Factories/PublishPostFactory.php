<?php

namespace App\Factories;

use App\Config\Database;
use App\Repository\PostRepository;
use App\Repository\UserRepository;
use App\Service\PublishPostService;

class PublishPostFactory
{
    public static function create(): PublishPostService
    {
        $connection = Database::getConnection();
        $postRepository = new PostRepository($connection);
        $userRepository = new UserRepository($connection);
        
        return new PublishPostService($postRepository, $userRepository);
    }
}