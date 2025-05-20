<?php

namespace App\Controller;

use App\App\View;
use App\Helper\ApiResponse;
use App\Exception\AppException;
use App\Factories\SessionFactory;
use App\Factories\UserDeleteFactory;
use App\Factories\UserRegisterFactory;
use App\Factories\UserLoginFactory;
use App\Factories\UserUpdateFactory;
use App\Factories\UserUpdatePasswordFactory;
use App\Service\SessionService;
use App\Service\UserLoginService;
use App\Service\UserUpdateService;
use App\Service\UserRegisterService;
use App\Service\UserDeleteService;
use App\Service\UserUpdatePasswordService;
use App\Model\Users\UserLoginRequest;
use App\Model\Users\UserDeleteRequest;
use App\Model\Users\UserUpdateRequest;
use App\Model\Users\UserRegisterRequest;
use App\Model\Users\UserPasswordUpdateRequest;

class UserController
{
  private SessionService $sessionService;
  private UserRegisterService $userRegisterService;
  private UserLoginService $userLoginService;
  private UserUpdateService $userUpdateService;
  private UserUpdatePasswordService $userUpdatePasswordService;
  private UserDeleteService $userDeleteService;
  
  public function __construct()
  {
    $this->sessionService = SessionFactory::create();
    $this->userRegisterService = UserRegisterFactory::create();
    $this->userLoginService = UserLoginFactory::create();
    $this->userUpdateService = UserUpdateFactory::create();
    $this->userUpdatePasswordService = UserUpdatePasswordFactory::create();
    $this->userDeleteService = UserDeleteFactory::create();
  }
  
  public function register()
  {
    $request = new UserRegisterRequest();

    try {
      $request->validate();
      $result = $this->userRegisterService->execute($request);
      $response = ApiResponse::success(
        $result->toArray(), 
        $result->getMessage(),
        $result->getCode()
      );
      View::renderJson($response, $result->getCode());

    } catch (AppException $exception) {
      $response = ApiResponse::error(
        $exception->getMessage(), 
        $exception->getCode()
      );
      View::renderJson($response, $exception->getCode());
    }
  }
  
  public function login()
  {
    $request = new UserLoginRequest();

    try {
      $request->validate();
      $result = $this->userLoginService->execute($request);
      $session = $this->sessionService->create($result->toArray()['id']);
      $response = ApiResponse::success(
        $result->toArray(), 
        $result->getMessage(),
        $result->getCode()
      );
      View::renderJson($response, $result->getCode());

    } catch (AppException $exception) {
      $response = ApiResponse::error(
        $exception->getMessage(), 
        $exception->getCode()
      );
      View::renderJson($response, $exception->getCode());
    }
  }
  
  public function update()
  {
    $user = $this->sessionService->current();

    $request = new UserUpdateRequest();
    $request->userId = $user->getId();

    try {
      $request->validate();
      $result = $this->userUpdateService->execute($request);
      $response = ApiResponse::success(
        $result->toArray(), 
        $result->getMessage(),
        $result->getCode()
      );
      View::renderJson($response, $result->getCode());

    } catch (AppException $exception) {
      $response = ApiResponse::error(
        $exception->getMessage(), 
        $exception->getCode()
      );
      View::renderJson($response, $exception->getCode());
    }
   
  }
  
  public function updatePassword()
  {
    $user = $this->sessionService->current();
    
    $request = new UserPasswordUpdateRequest();
    $request->userId = $user->getId();

    try {
      $request->validate();
      $result = $this->userUpdatePasswordService->execute($request);
      $response = ApiResponse::success(
        $result->toArray(), 
        $result->getMessage(),
        $result->getCode()
      );
      View::renderJson($response, $result->getCode());

    } catch (AppException $exception) {
      $response = ApiResponse::error(
        $exception->getMessage(), 
        $exception->getCode()
      );
      View::renderJson($response, $exception->getCode());
    }
  }

  public function delete()
  {
    $user = $this->sessionService->current();

    $request = new UserDeleteRequest();
    $request->currUserId = $user->getId();

    try {
      $request->validate();
      $result = $this->userDeleteService->execute($request);
      $response = ApiResponse::success(
        $result->toArray(), 
        $result->getMessage(),
        $result->getCode()
      );
      View::renderJson($response, $result->getCode());

    } catch (AppException $exception) {
      $response = ApiResponse::error(
        $exception->getMessage(), 
        $exception->getCode()
      );
      View::renderJson($response, $exception->getCode());
    }
       
  }
  
}