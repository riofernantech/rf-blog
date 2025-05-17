<?php

namespace App\Factories;

use App\Config\Database;
use App\Service\UserLoginService;
use App\Repository\UserRepository;

class UserLoginFactory
{
    public static function create(): UserLoginService
    {
        $connection = Database::getConnection();
        $userRepository = new UserRepository($connection);
        return new UserLoginService($userRepository);
    }   
}