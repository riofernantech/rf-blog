<?php

namespace App\Factories;

use App\Config\Database;
use App\Service\UserUpdatePasswordService;
use App\Repository\UserRepository;

class UserUpdatePasswordFactory
{
    public static function create(): UserUpdatePasswordService
    {
        $connection = Database::getConnection();
        $userRepository = new UserRepository($connection);
        return new UserUpdatePasswordService($userRepository);
    }
}