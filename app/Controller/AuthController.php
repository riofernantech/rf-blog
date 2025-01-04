<?php

namespace App\Controller;

use App\Config\Database;
use App\App\View;
use App\Repository\UserRepository;
use App\Repository\SessionRepository;
use App\Service\UserService;
use App\Service\SessionService;

class AuthController
{
  private UserService $userService;
  private SessionService $sessionService;
  
  public function __construct()
  {
    $connection = Database::getConnection();
   
    $userRepository = new UserRepository($connection);
    $this->userService = new UserService($userRepository);
    
    $sessionRepository = new SessionRepository($connection);
    $this->sessionService = new SessionService($sessionRepository, $userRepository);
    
  }
  
  public function login() 
  {
    $data["title"] = "Login";
    View::render("auth/header", $data);
    View::render("auth/index");
  }
  
  public function register() 
  {
    $data["title"] = "Register";
    View::render("auth/header", $data);
    View::render("auth/register");
  }
  
  public function logout()
  {
    $this->sessionService->destroy();
    View::redirect("/");
  }

}