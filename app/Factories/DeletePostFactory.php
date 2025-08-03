<?php

namespace App\Factories;

use App\Config\Database;
use App\Repository\PostRepository;
use App\Service\DeletePostService;
use App\Repository\CommentRepository;
use App\Repository\PostMessageRepository;
use App\Repository\UserRepository;

class DeletePostFactory
{
    public static function create(): DeletePostService
    {
        $connection = Database::getConnection();
        $postRepository = new PostRepository($connection);
        $commentRepository = new CommentRepository($connection);
        $userRepository = new UserRepository($connection);
        $postMessageRepository = new PostMessageRepository($connection);
        
        return new DeletePostService($postRepository, $commentRepository, $userRepository, $postMessageRepository);
    }
}