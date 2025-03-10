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
use App\Model\Users\UserShowAllRequest;
use App\Model\Users\UserShowAllResponse;
use App\Model\Posts\PostShowAllRequest;
use App\Model\Posts\PostShowByUserRequest;
use App\Model\Posts\PostAddRequest;
use App\Model\Posts\PostUpdateRequest;
use App\Model\Posts\PostDeleteRequest;
use App\Service\UserService;
use App\Service\SessionService;
use App\Service\PostService;
use App\Service\CommentService;
use App\Service\CategoryService;

class AdminController
{
  private SessionService $sessionService;
  private UserService $userService;
  private PostService $postService;
  private CommentService $commentService;
  private CategoryService $categoryService;

  private $user;
  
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
    $this->userService = new UserService($userRepository);
    $this->postService = new PostService($postRepository, $commentRepository);
    $this->commentService = new CommentService($commentRepository);
    $this->categoryService = new CategoryService($categoryRepository);

    $this->user = $this->sessionService->current();
    
    $this->dataPerPage = $_ENV["DATA_DASHBOARD_PER_PAGE"];
  }

  // ***
  // view admin dashboard
  // ***
  public function index()
  {
    $status = 1;
    
    $data["user"] = $this->user;
    $data["title"] = "Admin Dashboard";
    $data["totalposts"] = $this->postService->countTotalUserPosts($data["user"]->id, $status);
    $data["totalcomments"] = $this->commentService->countTotalbyUserPosts($data["user"]->id);
    
    View::render("admin/header", $data);
    View::render("admin/index", $data);
  }
  
  // ***
  // view dashboard list posts
  // ***
  public function viewPosts(int $page)
  {
    $limit = $this->dataPerPage;
    $status = 1;
    
    try {
      $data["page"] = $page;
      $data["title"] = "Posts";
      $data["user"] = $this->user;
      $request = new PostShowByUserRequest($data["user"]->id, $status, $page, $limit, 'DESC');
      $result = $this->postService->showByUserWithPagination($request)->toArray();
      $data["totalpages"] = $result["totalpages"];
      $data["posts"] = $result["posts"];

      View::render("admin/header", $data);
      View::render("admin/post/index", $data);
    } catch (ValidationException $exception) {
      $data["totalpages"] = 0;
      $data["posts"] = null;
      $data["error"] = $exception->getMessage();

      View::render("admin/header", $data);
      View::render("admin/post/index", $data);
    }
  }

  public function viewDrafts(int $page)
  {
    $limit = $this->dataPerPage;
    $status = 0;
    
    try {
      $data["page"] = $page;
      $data["title"] = "Posts";
      $data["user"] = $this->user;
      $request = new PostShowByUserRequest($data["user"]->id, $status, $page, $limit, 'DESC');
      $result = $this->postService->showByUserWithPagination($request)->toArray();
      $data["totalpages"] = $result["totalpages"];
      $data["posts"] = $result["posts"];

      View::render("admin/header", $data);
      View::render("admin/post/draft", $data);
    } catch (ValidationException $exception) {
      $data["totalpages"] = 0;
      $data["posts"] = null;
      $data["error"] = $exception->getMessage();

      View::render("admin/header", $data);
      View::render("admin/post/draft", $data);
    }
  }

  // ***
  // view dashboard list comments
  // ***
  public function viewComments(int $page)
  {
    $limit = 10;
    
    try {
      $data["page"] = $page;
      $data["title"] = "Comments";
      $data["user"] = $this->user;
      $result = $this->commentService->showByUserPosts($data["user"]->id, $page, $limit)->toArray();
      $data["totalpages"] = $result["totalpages"];
      $data["comments"] = $result["comments"];

      View::render("admin/header", $data);
      View::render("admin/comment/index", $data);
    } catch (ValidationException $exception) {
      $data["totalpages"] = 0;
      $data["comments"] = null;
      $data["error"] = $exception->getMessage();

      View::render("admin/header", $data);
      View::render("admin/comment/index", $data);
    }
  }
  
  // ***
  // view dashboard form create post
  // ***
  public function viewCreatePost()
  {
    try {
      $data["user"] = $this->user;
      $data["title"] = "Create Post";
      $data["categories"] = $this->categoryService->showAll();

      View::render("dashboard/header", $data);
      View::render("dashboard/post/create", $data);
    } catch (ValidationException $exception) {
      $data["error"] = $exception->getMessage();
      View::render("dashboard/header", $data);
      View::render("dashboard/post/create", $data);
    }
  }

  // ***
  // view dashboard form edit post
  // ***
  public function viewEditPost(int $id)
  {
    try {
      $data["user"] = $this->user;
      $data["title"] = "Edit Post";
      $data["post"] = $this->postService->showByIdAndUser($id, $data["user"]->id);
      $data["categories"] = $this->categoryService->showAll();

      View::render("dashboard/header", $data);
      View::render("dashboard/post/edit", $data);
    } catch (ValidationException $exception) {
      view::redirect("/dashboard");
    }
  }
  
  
  
  // profile section
  public function viewEditProfile()
  {
    try {
      $data["title"] = "Edit Profile";
      $data["user"] = $this->user;
      View::render("admin/header", $data);
      View::render("dash_component/profile/index", $data);
    } catch (ValidationException $exception) {
      $data["error"] = $exception->getMessage();
      View::render("admin/header", $data);
      View::render("dash_component/profile/index", $data);
    }
  }
  
  public function viewEditPassword()
  {
    try {
      $data["title"] = "Edit Profile";
      $data["user"] = $this->user;
      
      View::render("admin/header", $data);
      View::render("dash_component/profile/password", $data);
    } catch (ValidationException $exception) {
      $data["error"] = $exception->getMessage();
      View::render("admin/header", $data);
      View::render("dash_component/profile/password", $data);
    }
  }

  // management users
  public function viewUsers(int $page)
  {
    $limit = 10;
    
    try {
      $data["page"] = $page;
      $data["title"] = "Users";
      $data["user"] = $this->user;

      $request = new UserShowAllRequest($page, $limit, 'DESC');
      $response = $this->userService->showAllWithPagination($request)->toArray();
      $data["totalpages"] = $response["totalpages"];
      $data["users"] = $response["users"];

      View::render("admin/header", $data);
      View::render("admin/management/users", $data);
    } catch (ValidationException $exception) {
      $data["totalpages"] = 0;
      $data["users"] = null;
      $data["error"] = $exception->getMessage();

      View::render("admin/header", $data);
      View::render("admin/management/users", $data);
    }
  }

  // ***
  // view admin all list posts
  // ***
  public function viewAllPosts(int $page)
  {
    $limit = $this->dataPerPage;
    
    try {
      $request = new PostShowAllRequest($page, $limit, 'DESC');
      $response = $this->postService->showAllWithPagination($request)->toArray();

      $data["page"] = $page;
      $data["title"] = "Users Posts";
      $data["user"] = $this->user;
      $data["totalpages"] = $response["totalpages"];
      $data["posts"] = $response["posts"];

      View::render("admin/header", $data);
      View::render("admin/management/posts", $data);
    } catch (ValidationException $exception) {
      $data["totalpages"] = 0;
      $data["posts"] = null;
      $data["error"] = $exception->getMessage();

      View::render("admin/header", $data);
      View::render("admin/management/posts", $data);
    }
  }
  
}
