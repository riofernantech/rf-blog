<?php

namespace App\Factories;

use App\Config\Database;
use App\Service\SessionService;
use App\Repository\UserRepository;
use App\Repository\SessionRepository;

class SessionFactory
{
    public static function create(): SessionService 
    {
        $connection = Database::getConnection();
        $sessionRepository = new SessionRepository($connection);
        $userRepository = new UserRepository($connection);
        
        return new SessionService($sessionRepository, $userRepository);
    }
}