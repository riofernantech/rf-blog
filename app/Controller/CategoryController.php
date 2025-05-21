<?php

namespace App\Controller;

use App\App\View;
use App\Helper\ApiResponse;
use App\Exception\AppException;
use App\Service\SessionService;
use App\Factories\SessionFactory;
use App\Service\CreateCategoryService;
use App\Service\UpdateCategoryService;
use App\Factories\CreateCategoryFactory;
use App\Factories\UpdateCategoryFactory;
use App\Model\Categories\CategoryCreateRequest;
use App\Model\Categories\CategoryUpdateRequest;

class CategoryController
{
  private SessionService $sessionService;
  private CreateCategoryService $createCategoryService;
  private UpdateCategoryService $updateCategoryService;
  
  public function __construct()
  {
    $this->sessionService = SessionFactory::create();
    $this->createCategoryService = CreateCategoryFactory::create();
    $this->updateCategoryService = UpdateCategoryFactory::create();
  }
  
  public function create()
  {
    $user = $this->sessionService->current();

    $request = new CategoryCreateRequest();
    $request->userId = $user->getId();

    try {
      $request->validate();
      $result = $this->createCategoryService->execute($request);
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
    
    $request = new CategoryUpdateRequest();
    $request->userId = $user->getId();

    try {
      $request->validate();
      $result = $this->updateCategoryService->execute($request);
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