<?php

namespace App\Factories;

use App\Config\Database;
use App\Repository\PostRepository;
use App\Service\UnReqPublishPostService;

class UnReqPublishPostFactory
{
    public static function create(): UnReqPublishPostService
    {
        $connection = Database::getConnection();
        $postRepository = new PostRepository($connection);
        
        return new UnReqPublishPostService($postRepository);
    }
}