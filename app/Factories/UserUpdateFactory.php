<?php

namespace App\Factories;

use App\Config\Database;
use App\Service\UserUpdateService;
use App\Repository\UserRepository;

class UserUpdateFactory
{
    public static function create(): UserUpdateService
    {
        $connection = Database::getConnection();
        $userRepository = new UserRepository($connection);
        return new UserUpdateService($userRepository);
    }
}