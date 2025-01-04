<?php

namespace App\Controller;

use App\App\View;
use App\Config\Database;
use App\Exception\ValidationException;
use App\Repository\UserRepository;
use App\Repository\SessionRepository;
use App\Model\Users\UserRegisterRequest;
use App\Model\Users\UserLoginRequest;
use App\Model\Users\UserPasswordUpdateRequest;
use App\Model\Users\UserUpdateRequest;
use App\Service\UserService;
use App\Service\SessionService;

class UserController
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
  
  public function postRegister()
  {
    $request = new UserRegisterRequest();
    $request->name = $_POST["name"];
    $request->password = $_POST["password"];
    $request->confirm_password = $_POST["confirm_password"];
    $request->avatar = $_FILES["avatar"];
    
    try {
      $user = $this->userService->register($request);
      view::renderJson($user, 200);
    } catch (ValidationException $exception) {
      view::renderJson($exception->getMessage(), 301);
    }
  }
  
  public function postLogin()
  {
    $request = new UserLoginRequest();
    $request->name = $_POST["name"];
    $request->password = $_POST["password"];
    
    try {
      $user = $this->userService->login($request);
      $this->sessionService->create($user->user->id);
      view::renderJson($user, 200);
    } catch (ValidationException $exception) {
      view::renderJson($exception->getMessage(), 300);
    }
  }
  
  public function postUpdate()
  {
    $user = $this->sessionService->current();

    $request = new UserUpdateRequest();
    $request->id = $user->id;
    $request->name = $_POST["name"];
    $request->avatar = $_FILES["avatar"];

    try {
      $user = $this->userService->updateProfile($request);
      view::renderJson($user, 200);
    } catch (ValidationException $exception) {
      view::renderJson($exception->getMessage(), 301);
    }
  }
  
  public function postUpdatePassword()
  {
    $user = $this->sessionService->current();

    $request = new UserPasswordUpdateRequest();
    $request->id = $user->id;
    $request->oldPassword = $_POST["old_password"];
    $request->newPassword = $_POST["new_password"];

    try {
      $user = $this->userService->updatePassword($request);
      view::renderJson($user, 200);
    } catch (ValidationException $exception) {
      view::renderJson($exception->getMessage(), 301);
    }
  }
  
}