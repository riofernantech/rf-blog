<?php

namespace App\Factories;

use App\Config\Database;
use App\Repository\PostRepository;
use App\Repository\CommentRepository;
use App\Service\CreateCommentService;

class CreateCommentFactory
{
    public static function create(): CreateCommentService
    {
        $connection = Database::getConnection();
        $postRepository = new PostRepository($connection);
        $commentRepository = new CommentRepository($connection);
        
        return new CreateCommentService($commentRepository, $postRepository);
    }
}