<?php

namespace App\Factories;

use App\Config\Database;
use App\Service\GetUserService;
use App\Repository\UserRepository;

class GetUserFactory
{
    public static function create(): GetUserService
    {
        $connection = Database::getConnection();
        $userRepository = new UserRepository($connection);
        return new GetUserService($userRepository);
    }
}