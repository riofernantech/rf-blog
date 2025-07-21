<?php

namespace App\Controller;

use App\App\View;
use App\Exception\AppException;
use App\Service\GetPostService;
use App\Service\GetUserService;
use App\Service\SessionService;
use App\Factories\GetPostFactory;
use App\Factories\GetUserFactory;
use App\Factories\SessionFactory;
use App\Service\GetCommentService;
use App\Service\GetCategoryService;
use App\Factories\GetCommentFactory;
use App\Factories\GetCategoryFactory;
use App\Model\Posts\PostGetAllReq;
use App\Model\Users\UserGetAllReq;
use App\Model\Comments\CommentGetAllReq;

class AdminController
{
  private SessionService $sessionService;
  private GetUserService $getUserService;
  private GetPostService $getPostService;
  private GetCommentService $getCommentService;
  private GetCategoryService $getCategoryService;

  private $dataPerPage;

  public function __construct()
  {
    $this->sessionService = SessionFactory::create();
    $this->getUserService = GetUserFactory::create();
    $this->getPostService = GetPostFactory::create();
    $this->getCommentService = GetCommentFactory::create();
    $this->getCategoryService = GetCategoryFactory::create();
    
    $this->dataPerPage = $_ENV["DATA_DASHBOARD_PER_PAGE"];
  }

  public function index()
  {  
    $data["user"] = $this->sessionService->current();
    $data["title"] = "Admin Dashboard";
    $data["totalposts"] = $this->getPostService->getTotal();
    $data["totalcomments"] = $this->getCommentService->getTotal();
    
    View::render("admin/header", $data);
    View::render("admin/index", $data);
  }
  
  public function viewAllUsers(int $page)
  {
    $limit = $this->dataPerPage;
    
    $data["user"] = $this->sessionService->current();
    $data["title"] = "Users";
    $data["page"] = $page;
    
    $request = new UserGetAllReq($page, $limit);

    try {
      $response = $this->getUserService->getAll($request)->toArray();
      $data["totalpages"] = $response["totalpages"];
      $data["users"] = $response["users"];

      View::render("admin/header", $data);
      View::render("admin/users/index", $data);
    } catch (AppException $e) {
      $data["totalpages"] = 0;
      $data["users"] = null;
      $data["error"] = $e->getMessage();

      View::render("admin/header", $data);
      View::render("admin/users/index", $data);
    }
  }

  public function viewAllPosts(int $page)
  {
    $limit = $this->dataPerPage;

    $data["user"] = $this->sessionService->current();
    $data["title"] = "Users Posts";
    $data["page"] = $page;

    $request = new PostGetAllReq($page, $limit);
    
    try {
      $response = $this->getPostService->getAll($request)->toArray();
      $data["totalpages"] = $response["totalpages"];
      $data["posts"] = $response["posts"];

      View::render("admin/header", $data);
      View::render("admin/posts/index", $data);
    } catch (AppException $e) {
      $data["totalpages"] = 0;
      $data["posts"] = null;
      $data["error"] = $e->getMessage();

      View::render("admin/header", $data);
      View::render("admin/posts/index", $data);
    }
  }

  public function viewReqPublish(int $page)
  {
    $limit = $this->dataPerPage;

    $data["user"] = $this->sessionService->current();
    $data["title"] = "Users Posts";
    $data["page"] = $page;

    $request = new PostGetAllReq($page, $limit);
    
    try {
      $response = $this->getPostService->getByReqPublish($request)->toArray();
      $data["totalpages"] = $response["totalpages"];
      $data["posts"] = $response["posts"];

      View::render("admin/header", $data);
      View::render("admin/posts/request", $data);
    } catch (AppException $e) {
      $data["totalpages"] = 0;
      $data["posts"] = null;
      $data["error"] = $e->getMessage();

      View::render("admin/header", $data);
      View::render("admin/posts/request", $data);
    }
  }

  public function viewAllCategories()
  {
    $data["user"] = $this->sessionService->current();
    $data["title"] = "Users Posts";
    
    try {
      $data["categories"] = $this->getCategoryService->getAll()->toArray();

      View::render("admin/header", $data);
      View::render("admin/categories/index", $data);
    } catch (AppException $e) {
      $data["categories"] = null;
      $data["error"] = $e->getMessage();

      View::render("admin/header", $data);
      View::render("admin/categories/index", $data);
    }
  }

  public function viewAllComments(int $page)
  {
    $limit = $this->dataPerPage;
    
    $data["user"] = $this->sessionService->current();
    $data["title"] = "Users Comments";
    $data["page"] = $page;
    $request = new CommentGetAllReq($page, $limit);
    
    try {
      $response = $this->getCommentService->getAll($request)->toArray();
      $data["totalpages"] = $response["totalpages"];
      $data["comments"] = $response["comments"];

      View::render("admin/header", $data);
      View::render("admin/comments/index", $data);
    } catch (AppException $e) {
      $data["totalpages"] = 0;
      $data["comments"] = null;
      $data["error"] = $e->getMessage();

      View::render("admin/header", $data);
      View::render("admin/comments/index", $data);
    }
  }
  
}
