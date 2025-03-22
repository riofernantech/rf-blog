<?php

namespace App\Controller;

use App\App\View;
use App\Config\Database;
use App\Exception\ValidationException;
use App\Repository\UserRepository;
use App\Repository\SessionRepository;
use App\Repository\PostRepository;
use App\Repository\CommentRepository;
use App\Model\Users\UserRegisterRequest;
use App\Model\Users\UserLoginRequest;
use App\Model\Users\UserPasswordUpdateRequest;
use App\Model\Users\UserUpdateRequest;
use App\Model\Users\UserDeleteRequest;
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
    $sessionRepository = new SessionRepository($connection);
    $postRepository = new PostRepository($connection);
    $commentRepository = new CommentRepository($connection);
    
    $this->userService = new UserService($userRepository, $postRepository, $commentRepository);
    $this->sessionService = new SessionService($sessionRepository, $userRepository);
    
  }
  
  public function postRegister()
  {
    $request = new UserRegisterRequest();

    try {
      $request->validate();
      $user = $this->userService->register($request)->toArray();
      view::renderJson($user, 201);
    } catch (ValidationException $exception) {
      view::renderJson($exception->getMessage(), 301);
    }
  }
  
  public function postLogin()
  {
    $request = new UserLoginRequest();
    
    try {
      $request->validate();
      $user = $this->userService->login($request)->toArray();
      $this->sessionService->create($user["id"]);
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

    try {
      $request->validate();
      $user = $this->userService->updateProfile($request)->toArray();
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
       
    try {
      $request->validate();
      $user = $this->userService->updatePassword($request)->toArray();
      view::renderJson($user, 200);
    } catch (ValidationException $exception) {
      view::renderJson($exception->getMessage(), 301);
    }
  }

  public function postDelete()
  {
    $user = $this->sessionService->current();

    $request = new UserDeleteRequest();
       
    try {
      $request->validate();
      $user = $this->userService->deleteUserAndDAta($request)->toArray();
      view::renderJson($user, 200);
    } catch (ValidationException $exception) {
      view::renderJson($exception->getMessage(), 301);
    }
  }
  
}