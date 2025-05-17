<?php

namespace App\Factories;

use App\Config\Database;
use App\Repository\PostRepository;
use App\Repository\UserRepository;
use App\Service\ApprovalPostService;
use App\Repository\PostMessageRepository;

class ApprovalPostFactory
{
    public static function create(): ApprovalPostService
    {
        $connection = Database::getConnection();
        $postRepository = new PostRepository($connection);
        $userRepository = new UserRepository($connection);
        $postMessageRepository = new PostMessageRepository($connection);
        
        return new ApprovalPostService($postRepository, $userRepository, $postMessageRepository);
    }
}