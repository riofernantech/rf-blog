<?php

namespace App\Controller;

use App\App\View;
use App\Config\Database;
use App\Exception\ValidationException;
use App\Repository\UserRepository;
use App\Repository\SessionRepository;
use App\Repository\PostRepository;
use App\Repository\CommentRepository;
use App\Service\SessionService;
use App\Service\PostService;
use App\Service\CommentService;

class HomeController
{
  private SessionService $sessionService;
  private PostService $postService;
  private CommentService $commentService;
  
  private $dataPerPage;

  public function __construct()
  {
    $connection = Database::getConnection();
    
    $userRepository = new UserRepository($connection);
    $sessionRepository = new SessionRepository($connection);
    $postRepository = new PostRepository($connection);
    $commentRepository = new CommentRepository($connection);
    
    $this->sessionService = new SessionService($sessionRepository, $userRepository);
    $this->postService = new PostService($postRepository, $commentRepository);
    $this->commentService = new CommentService($commentRepository);
    
    $this->dataPerPage = $_ENV["DATA_PER_PAGE"];
  }

  // ***
  // view list posts for guest
  // render view and return all post
  // ***
  public function index()
  { 
    $limit = $this->dataPerPage;
    
    $data["title"] = "Home";
    $data["user"] = $this->sessionService->current();
    $data["category"] = null;
    $data["search"] = null;
    View::render("public/posts/header", $data);
    View::render("public/posts/index", $data);
  }
  
  // ***
  // view list posts for guest
  // render view and return all post
  // ***
  public function showByCategory($category)
  { 
    $limit = $this->dataPerPage;
    
    $data["title"] = "Category";
    $data["user"] = $this->sessionService->current();
    $data["category"] = $category;
    $data["search"] = null;
    View::render("public/posts/header", $data);
    View::render("public/posts/index", $data);
  }
  
  // ***
  // view list posts for guest
  // render view and return all post
  // ***
  public function showBySearch($search)
  { 
    $limit = $this->dataPerPage;
    
    $data["title"] = "Search";
    $data["user"] = $this->sessionService->current();
    $data["category"] = null;
    $data["search"] = $search;
    View::render("public/posts/header", $data);
    View::render("public/posts/index", $data);
  }

  // ***
  // view post for guest
  // render view and return single post with comments
  // ***
  public function show($post_id, $post_slug)
  {
    try {
      $data["title"] = "Show";
      $data["user"] = $this->sessionService->current();
      $data["post"] = $this->postService->showByIdAndSlug($post_id, $post_slug);
      $data["comments"] = $this->commentService->showByPost($data["post"]["id"]);
      $data["totalComments"] = count($data["comments"]);
      View::render("public/posts/header", $data);
      View::render("public/posts/show", $data);
    } catch (ValidationException $exception) {
      view::redirect("/");
    }
  }

  public function notFound()
  { 
    View::render("public/notfound/error");
  }
  
}
