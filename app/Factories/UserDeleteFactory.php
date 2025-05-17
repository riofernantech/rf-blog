<?php

namespace App\Factories;

use App\Config\Database;
use App\Repository\PostRepository;
use App\Repository\UserRepository;
use App\Service\UserDeleteService;
use App\Repository\CommentRepository;

class UserDeleteFactory
{
    public static function create(): UserDeleteService
    {
        $connection = Database::getConnection();
        $userRepository = new UserRepository($connection);
        $postRepository = new PostRepository($connection);
        $commentRepository = new CommentRepository($connection);
        return new UserDeleteService($userRepository, $postRepository, $commentRepository);
    }
}