<?php

namespace App\Middleware;

use App\App\View;
use App\Config\Database;
use App\Repository\SessionRepository;
use App\Repository\UserRepository;
use App\Service\SessionService;

class MustAdminMiddleware implements Middleware
{
    private SessionService $sessionService;

    public function __construct()
    {
        $sessionRepository = new SessionRepository(Database::getConnection());
        $userRepository = new UserRepository(Database::getConnection());
        $this->sessionService = new SessionService($sessionRepository, $userRepository);
    }

    function before(): void
    {
        $user = $this->sessionService->current();
        if ($user->getRole() !== "admin") {
            View::redirect("/");
        }
    }
}