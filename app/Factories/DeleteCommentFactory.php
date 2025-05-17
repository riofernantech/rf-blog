<?php

namespace App\Factories;

use App\Config\Database;
use App\Repository\PostRepository;
use App\Repository\UserRepository;
use App\Repository\CommentRepository;
use App\Service\DeleteCommentService;

class DeleteCommentFactory
{
    public static function create(): DeleteCommentService
    {
        $connection = Database::getConnection();
        $postRepository = new PostRepository($connection);
        $commentRepository = new CommentRepository($connection);
        $userRepository = new UserRepository($connection);
        
        return new DeleteCommentService($commentRepository, $postRepository, $userRepository);
    }
}