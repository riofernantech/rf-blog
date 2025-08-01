<?php

namespace App\Controller;

use App\App\View;
use App\Helper\ApiResponse;
use App\Exception\AppException;
use App\Service\GetPostService;
use App\Service\SessionService;
use App\Factories\GetPostFactory;
use App\Factories\SessionFactory;
use App\Service\CreatePostService;
use App\Service\DeletePostService;
use App\Service\UpdatePostService;
use App\Service\PublishPostService;
use App\Service\UnReqPublishPostService;
use App\Factories\UnReqPublishPostFactory;
use App\Factories\CreatePostFactory;
use App\Factories\DeletePostFactory;
use App\Factories\UpdatePostFactory;
use App\Service\ApprovalPostService;
use App\Factories\PublishPostFactory;
use App\Factories\ApprovalPostFactory;
use App\Model\Posts\PostCreateReq;
use App\Model\Posts\PostDeleteReq;
use App\Model\Posts\PostGetAllReq;
use App\Model\Posts\PostUpdateReq;
use App\Model\Posts\PostPublishReq;
use App\Model\Posts\PostApprovalReq;
use App\Model\Posts\PostGetByUserReq;
use App\Model\Posts\PostGetBySearchReq;
use App\Model\Posts\PostUnReqPublishReq;
use App\Model\Posts\PostGetByCategoryReq;
use App\Service\TinymceImageService;

class PostController
{
  private SessionService $sessionService;
  private CreatePostService $createPostService;
  private UpdatePostService $updatePostService;
  private DeletePostService $deletePostService;
  private PublishPostService $publishPostService;
  private ApprovalPostService $approvalPostService;
  private UnReqPublishPostService $unReqPublishPostService;
  private GetPostService $getPostService;
  private TinymceImageService $tinymceImageService;
  
  private $dataPerPage;

  public function __construct()
  {
    $this->sessionService = SessionFactory::create();
    $this->createPostService = CreatePostFactory::create();
    $this->updatePostService = UpdatePostFactory::create();
    $this->deletePostService = DeletePostFactory::create();
    $this->publishPostService = PublishPostFactory::create();
    $this->approvalPostService = ApprovalPostFactory::create();
    $this->unReqPublishPostService = UnReqPublishPostFactory::create();
    $this->getPostService = GetPostFactory::create();
    $this->tinymceImageService = new TinymceImageService();
    
    $this->dataPerPage = $_ENV["DATA_PER_PAGE"];
  }
  

  public function showAll(int $page)
  {
    $order = isset($_GET["order"]) ? $_GET["order"] : "DESC";
    $request = new PostGetAllReq($page, $this->dataPerPage, $order);

    try {
      $result = $this->getPostService->getAll($request);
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

  public function showByCategory(string $category, int $page)
  {
    $order = isset($_GET["order"]) ? $_GET["order"] : "DESC";
    $request = new PostGetByCategoryReq($category, $page, $this->dataPerPage, $order);

    try {
      $result = $this->getPostService->getByCategory($request);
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

  public function showBySearch(string $search, int $page)
  {
    $order = isset($_GET["order"]) ? $_GET["order"] : "DESC";
    $request = new PostGetBySearchReq($search, $page, $this->dataPerPage, $order);

    try {
      $result = $this->getPostService->getBySearch($request);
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

  public function showByUser(int $userId, int $page)
  {
    $order = isset($_GET["order"]) ? $_GET["order"] : "DESC";
    $isDraft = 0;
    $isPublished = 1;

    $request = new PostGetByUserReq(
      $userId, 
      $isDraft,
      $isPublished,
      $page, 
      $this->dataPerPage,
      $order
    );

    try {
      $result = $this->getPostService->getByUser($request);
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

  public function create()
  {
    $user = $this->sessionService->current();

    $request = new PostCreateReq();
    $request->userId = $user->getId();

    try {
      $request->validate();
      $result = $this->createPostService->execute($request);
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

    $request = new PostUpdateReq();
    $request->userId = $user->getId();

    try {
      $request->validate();
      $result = $this->updatePostService->execute($request);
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

    $request = new PostDeleteReq();
    $request->userId = $user->getId();

    try {
      $request->validate();
      $result = $this->deletePostService->execute($request);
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

  public function publish()
  {
    $user = $this->sessionService->current();

    $request = new PostPublishReq();
    $request->userId = $user->getId();

    try {
      $request->validate();
      $result = $this->publishPostService->execute($request);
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

  public function approval()
  {
    $user = $this->sessionService->current();

    $request = new PostApprovalReq();
    $request->userId = $user->getId();

    try {
      $request->validate();
      $result = $this->approvalPostService->execute($request);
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

  public function unReqPublish()
  {
    $user = $this->sessionService->current();

    $request = new PostUnReqPublishReq();
    $request->userId = $user->getId();

    try {
      $request->validate();
      $result = $this->unReqPublishPostService->execute($request);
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
  
  public function tinymceImageUpload ()
  {
    return $this->tinymceImageService->execute();
  }
  
}
