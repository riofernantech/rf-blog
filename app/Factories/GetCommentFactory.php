<?php

namespace App\Factories;

use App\Config\Database;
use App\Repository\CommentRepository;
use App\Service\GetCommentService;

class GetCommentFactory
{
    public static function create(): GetCommentService
    {
        $connection = Database::getConnection();
        $commentRepository = new CommentRepository($connection);
        
        return new GetCommentService($commentRepository);
    }
}