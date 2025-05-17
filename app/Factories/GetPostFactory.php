<?php

namespace App\Factories;

use App\Config\Database;
use App\Repository\PostRepository;
use App\Service\GetPostService;

class GetPostFactory
{
    public static function create(): GetPostService
    {
        $connection = Database::getConnection();
        $postRepository = new PostRepository($connection);
        
        return new GetPostService($postRepository);
    }
}