<?php

namespace App\Controller;

use App\App\View;
use App\Helper\ApiResponse;
use App\Factories\SessionFactory;
use App\Factories\CreateCommentFactory;
use App\Factories\DeleteCommentFactory;
use App\Service\SessionService;
use App\Service\CreateCommentService;
use App\Service\DeleteCommentService;
use App\Model\Comments\CommentCreateRequest;
use App\Model\Comments\CommentDeleteRequest;
use App\Exception\AppException;

class CommentController
{
  private SessionService $sessionService;
  private CreateCommentService $createCommentService;
  private DeleteCommentService $deleteCommentService;
  
  public function __construct()
  {
    $this->sessionService = SessionFactory::create();
    $this->createCommentService = CreateCommentFactory::create();
    $this->deleteCommentService = DeleteCommentFactory::create();
  }
  
  public function create()
  {
    $user = $this->sessionService->current();

    $request = new CommentCreateRequest();
    $request->userId = $user->getId();

    try {
      $request->validate();
      $result = $this->createCommentService->execute($request);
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
    
    $request = new CommentDeleteRequest();
    $request->userId = $user->getId();

    try {
      $request->validate();
      $result = $this->deleteCommentService->execute($request);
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