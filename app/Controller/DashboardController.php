<?php

namespace App\Controller;

use App\App\View;
use App\Exception\AppException;
use App\Service\GetPostService;
use App\Service\SessionService;
use App\Factories\GetPostFactory;
use App\Factories\SessionFactory;
use App\Service\GetCommentService;
use App\Service\GetCategoryService;
use App\Factories\GetCommentFactory;
use App\Factories\GetCategoryFactory;
use App\Exception\ValidationException;
use App\Model\Comments\CommentGetByUserPostsRequest;
use App\Model\Posts\PostGetByUserRequest;

class DashboardController
{
  private SessionService $sessionService;
  private GetPostService $getPostService;
  private GetCommentService $getCommentService;
  private GetCategoryService $getCategoryService;

  private $dataPerPage;

  public function __construct()
  {
    $this->sessionService = SessionFactory::create();
    $this->getPostService = GetPostFactory::create();
    $this->getCommentService = GetCommentFactory::create();
    $this->getCategoryService = GetCategoryFactory::create();
    
    $this->dataPerPage = $_ENV["DATA_DASHBOARD_PER_PAGE"];
  }

  public function index()
  { 
    $data["title"] = "Dashboard";
    $data["user"] = $this->sessionService->current();
    $data["totalposts"] = $this->getPostService->getTotalByUser($data["user"]->getId());
    $data["totalcomments"] = $this->getCommentService->getTotalByUserPosts($data["user"]->getId());
    
    View::render("dashboard/header", $data);
    View::render("dashboard/index", $data);
  }

  public function viewPostsPublished(int $page)
  {
    $limit = $this->dataPerPage;
    $isDraft = 0;
    $isPublished = 1;
    
    $data["user"] = $this->sessionService->current();
    $data["title"] = "Posts";
    $data["page"] = $page;
    
    $request = new PostGetByUserRequest(
      $data["user"]->getId(), 
      $isDraft, 
      $isPublished, 
      $page, 
      $limit
    );

    try {
      $response = $this->getPostService->getByUser($request)->toArray();
      $data["totalpages"] = $response["totalpages"];
      $data["posts"] = $response["posts"];

      View::render("dashboard/header", $data);
      View::render("dashboard/post/index", $data);
    } catch (AppException $e) {
      $data["totalpages"] = 0;
      $data["posts"] = null;
      $data["error"] = $e->getMessage();

      View::render("dashboard/header", $data);
      View::render("dashboard/post/index", $data);
    }
  }
  
  public function viewPostsDraft(int $page)
  {
    $limit = $this->dataPerPage;
    $isDraft = 1;
    $isPublished = 0;
    
    $data["user"] = $this->sessionService->current();
    $data["title"] = "Posts";
    $data["page"] = $page;

    $request = new PostGetByUserRequest(
      $data["user"]->getId(), 
      $isDraft, 
      $isPublished, 
      $page, 
      $limit
    );

    try {
      $response = $this->getPostService->getByUser($request)->toArray();
      $data["totalpages"] = $response["totalpages"];
      $data["posts"] = $response["posts"];

      View::render("dashboard/header", $data);
      View::render("dashboard/post/draft", $data);
    } catch (AppException $e) {
      $data["totalpages"] = 0;
      $data["posts"] = null;
      $data["error"] = $e->getMessage();

      View::render("dashboard/header", $data);
      View::render("dashboard/post/draft", $data);
    }
  }

  public function viewPostsRequest(int $page)
  {
    $limit = $this->dataPerPage;
    $isDraft = 0;
    $isPublished = 0;
    
    $data["user"] = $this->sessionService->current();
    $data["title"] = "Posts";
    $data["page"] = $page;

    $request = new PostGetByUserRequest(
      $data["user"]->getId(), 
      $isDraft,
      $isPublished, 
      $page, 
      $limit
    );

    try {
      $response = $this->getPostService->getByUser($request)->toArray();
      $data["totalpages"] = $response["totalpages"];
      $data["posts"] = $response["posts"];

      View::render("dashboard/header", $data);
      View::render("dashboard/post/request", $data);
    } catch (AppException $e) {
      $data["totalpages"] = 0;
      $data["posts"] = null;
      $data["error"] = $e->getMessage();

      View::render("dashboard/header", $data);
      View::render("dashboard/post/request", $data);
    }
  }

  public function viewComments(int $page)
  {
    $limit = $this->dataPerPage;

    $data["user"] = $this->sessionService->current();
    $data["title"] = "Comments";
    $data["page"] = $page;
    $request = new CommentGetByUserPostsRequest($data["user"]->getId(), $page, $limit);
    
    try {
      $response = $this->getCommentService->getByUserPosts($request)->toArray();
      $data["totalpages"] = $response["totalpages"];
      $data["comments"] = $response["comments"];

      View::render("dashboard/header", $data);
      View::render("dashboard/comment/index", $data);
    } catch (ValidationException $e) {
      $data["totalpages"] = 0;
      $data["comments"] = null;
      $data["error"] = $e->getMessage();

      View::render("dashboard/header", $data);
      View::render("dashboard/comment/index", $data);
    }
  }
  
  public function viewCreatePost()
  {
    $data["user"] = $this->sessionService->current();
    $data["title"] = "Create Post";

    try {
      $data["categories"] = $this->getCategoryService->getAll()->toArray();

      View::render("dashboard/header", $data);
      View::render("dashboard/post/create", $data);
    } catch (AppException $e) {
      $data["error"] = $e->getMessage();
      View::render("dashboard/header", $data);
      View::render("dashboardt/post/create", $data);
    }
  }

  public function viewEditPost(int $postId)
  {
    $data["user"] = $this->sessionService->current();
    $data["title"] = "Edit Post";

    try {
      $data["post"] = $this->getPostService->getById($postId);
      $data["categories"] = $this->getCategoryService->getAll()->toArray();

      View::render("dashboard/header", $data);
      View::render("dashboard/post/edit", $data);
    } catch (AppException $e) {
      $data["error"] = $e->getMessage();
      View::render("dashboard/header", $data);
      View::render("dashboardt/post/create", $data);
    }
  }
  
  public function viewEditProfile()
  {
    try {
      $data["title"] = "Edit Profile";
      $data["user"] = $this->sessionService->current();

      View::render("dashboard/header", $data);
      View::render("dashboard/profile/index", $data);
    } catch (AppException $e) {
      $data["error"] = $e->getMessage();
      View::render("dashboard/header", $data);
      View::render("dashboard/profile/index", $data);
    }
  }
  
  public function viewEditPassword()
  {
    try {
      $data["title"] = "Edit Profile";
      $data["user"] = $this->sessionService->current();

      View::render("dashboard/header", $data);
      View::render("dashboard/profile/password", $data);
    } catch (AppException $e) {
      $data["error"] = $e->getMessage();
      View::render("dashboard/header", $data);
      View::render("dashboard/profile/password", $data);
    }
  }
}
