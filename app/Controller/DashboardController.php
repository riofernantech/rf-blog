<?php

namespace App\Controller;

use App\App\View;
use App\Config\Database;
use App\Exception\ValidationException;
use App\Repository\UserRepository;
use App\Repository\SessionRepository;
use App\Repository\PostRepository;
use App\Repository\CommentRepository;
use App\Repository\CategoryRepository;
use App\Model\Posts\PostShowByUserRequest;
use App\Model\Posts\PostAddRequest;
use App\Model\Posts\PostUpdateRequest;
use App\Model\Posts\PostDeleteRequest;
use App\Service\SessionService;
use App\Service\PostService;
use App\Service\CommentService;
use App\Service\CategoryService;

class DashboardController
{
  private SessionService $sessionService;
  private PostService $postService;
  private CommentService $commentService;
  private CategoryService $categoryService;
  
  private $dataPerPage;

  public function __construct()
  {
    $connection = Database::getConnection();

    $userRepository = new UserRepository($connection);
    $sessionRepository = new SessionRepository($connection);
    $postRepository = new PostRepository($connection);
    $commentRepository = new CommentRepository($connection);
    $categoryRepository = new CategoryRepository($connection);
    
    $this->sessionService = new SessionService($sessionRepository, $userRepository);
    $this->postService = new PostService($postRepository, $commentRepository);
    $this->commentService = new CommentService($commentRepository);
    $this->categoryService = new CategoryService($categoryRepository);
    
    $this->dataPerPage = $_ENV["DATA_DASHBOARD_PER_PAGE"];
  }

  // ***
  // view dashboard
  // ***
  public function index()
  {
    $status = 1;
    
    $data["user"] = $this->sessionService->current();
    $data["title"] = "Dashboard";
    $data["totalposts"] = $this->postService->countTotalUserPosts($data["user"]->id, $status);
    $data["totalcomments"] = $this->commentService->countTotalbyUserPosts($data["user"]->id);
    
    View::render("dashboard/header", $data);
    View::render("dashboard/index", $data);
  }

  // ***
  // view dashboard list posts
  // ***
  public function viewAllPost(int $page)
  {
    $limit = $this->dataPerPage;
    $status = 1;
    
    try {
      $data["page"] = $page;
      $data["title"] = "Posts";
      $data["user"] = $this->sessionService->current();

      $request = new PostShowByUserRequest($data["user"]->id, $status, $page, $limit, 'DESC');
      $result = $this->postService->showByUserWithPagination($request)->toArray();
      $data["totalpages"] = $result["totalpages"];
      $data["posts"] = $result["posts"];
      View::render("dashboard/header", $data);
      View::render("dashboard/post/index", $data);
    } catch (ValidationException $exception) {
      $data["totalpages"] = 0;
      $data["posts"] = null;
      $data["error"] = $exception->getMessage();
      View::render("dashboard/header", $data);
      View::render("dashboard/post/index", $data);
    }
  }
  
  // ***
  // view dashboard list drafts
  // ***
  public function viewAllDraft(int $page)
  {
    $limit = $this->dataPerPage;
    $status = 0;
    
    try {
      $data["page"] = $page;
      $data["title"] = "Posts";
      $data["user"] = $this->sessionService->current();

      $request = new PostShowByUserRequest($data["user"]->id, $status, $page, $limit, 'DESC');
      $result = $this->postService->showByUserWithPagination($request)->toArray();
      $data["totalpages"] = $result["totalpages"];
      $data["posts"] = $result["posts"];
      View::render("dashboard/header", $data);
      View::render("dashboard/post/draft", $data);
    } catch (ValidationException $exception) {
      $data["totalpages"] = 0;
      $data["posts"] = null;
      $data["error"] = $exception->getMessage();
      View::render("dashboard/header", $data);
      View::render("dashboard/post/draft", $data);
    }
  }

  // ***
  // view dashboard list comments
  // ***
  public function viewAllComments(int $page)
  {
    $limit = 10;
    
    try {
      $data["page"] = $page;
      $data["title"] = "Comments";
      $data["user"] = $this->sessionService->current();
      $result = $this->commentService->showByUserPosts($data["user"]->id, $page, $limit)->toArray();
      $data["totalpages"] = $result["totalpages"];
      $data["comments"] = $result["comments"];

      View::render("dashboard/header", $data);
      View::render("dashboard/comment/index", $data);
    } catch (ValidationException $exception) {
      $data["totalpages"] = 0;
      $data["comments"] = null;
      $data["error"] = $exception->getMessage();

      View::render("dashboard/header", $data);
      View::render("dashboard/comment/index", $data);
    }
  }
  
  // ***
  // view dashboard form create post
  // ***
  public function viewCreatePost()
  {
    try {
      $data["user"] = $this->sessionService->current();
      $data["title"] = "Create Post";
      $data["categories"] = $this->categoryService->showAll();
      View::render("dashboard/header", $data);
      View::render("dash_component/post/create", $data);
    } catch (ValidationException $exception) {
      $data["error"] = $exception->getMessage();
      View::render("dashboard/header", $data);
      View::render("dash_component/post/create", $data);
    }
  }

  // ***
  // view dashboard form edit post
  // ***
  public function viewEditPost(int $id)
  {
    try {
      $data["user"] = $this->sessionService->current();
      $data["title"] = "Edit Post";
      $data["post"] = $this->postService->showByIdAndUser($id, $data["user"]->id);
      $data["categories"] = $this->categoryService->showAll();
      View::render("dashboard/header", $data);
      View::render("dash_component/post/edit", $data);
    } catch (ValidationException $exception) {
      view::redirect("/dashboard");
    }
  }
  
  
  
  // profile section
  public function viewEditProfile()
  {
    try {
      $data["title"] = "Edit Profile";
      $data["user"] = $this->sessionService->current();
      View::render("dashboard/header", $data);
      View::render("dash_component/profile/index", $data);
    } catch (ValidationException $exception) {
      $data["error"] = $exception->getMessage();
      View::render("dashboard/header", $data);
      View::render("dash_component/profile/index", $data);
    }
  }
  
  public function viewEditPassword()
  {
    try {
      $data["title"] = "Edit Profile";
      $data["user"] = $this->sessionService->current();
      View::render("dashboard/header", $data);
      View::render("dash_component/profile/password", $data);
    } catch (ValidationException $exception) {
      $data["error"] = $exception->getMessage();
      View::render("dashboard/header", $data);
      View::render("dash_component/profile/password", $data);
    }
  }
}
