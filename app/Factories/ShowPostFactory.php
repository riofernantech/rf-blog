<?php

namespace App\Factories;

use App\Config\Database;
use App\Service\ShowPostService;
use App\Repository\PostRepository;
use App\Repository\UserRepository;

class ShowPostFactory
{
    public static function create(): ShowPostService
    {
        $connection = Database::getConnection();
        $postRepository = new PostRepository($connection);
        $userRepository = new UserRepository($connection);
        
        return new ShowPostService($postRepository, $userRepository);
    }
}