<?php

namespace App\Controller;

use App\App\View;
use App\Factories\SessionFactory;
use App\Service\SessionService;

class AuthController
{
  private SessionService $sessionService;
  
  public function __construct()
  {
    $this->sessionService = SessionFactory::create();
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