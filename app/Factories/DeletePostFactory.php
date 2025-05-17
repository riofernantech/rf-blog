<?php

namespace App\Factories;

use App\Config\Database;
use App\Repository\PostRepository;
use App\Service\DeletePostService;
use App\Repository\CommentRepository;

class DeletePostFactory
{
    public static function create(): DeletePostService
    {
        $connection = Database::getConnection();
        $postRepository = new PostRepository($connection);
        $commentRepository = new CommentRepository($connection);
        
        return new DeletePostService($postRepository, $commentRepository);
    }
}