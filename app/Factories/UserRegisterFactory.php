<?php

namespace App\Factories;

use App\Config\Database;
use App\Repository\UserRepository;
use App\Service\UserRegisterService;

class UserRegisterFactory
{
    public static function create(): UserRegisterService
    {
        $connection = Database::getConnection();
        $userRepository = new UserRepository($connection);
        return new UserRegisterService($userRepository);
    }
}