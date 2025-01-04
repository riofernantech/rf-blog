<?php

namespace App\Controller;

use App\App\View;
use App\Config\Database;
use App\Exception\ValidationException;
use App\Repository\UserRepository;
use App\Repository\SessionRepository;
use App\Repository\PostRepository;
use App\Model\Posts\PostAddRequest;
use App\Model\Posts\PostUpdateRequest;
use App\Model\Posts\PostUpdateStatusRequest;
use App\Model\Posts\PostDeleteRequest;
use App\Service\SessionService;
use App\Service\PostService;

class PostController
{
  private SessionService $sessionService;
  private PostService $postService;
  
  private $dataPerPage;

  public function __construct()
  {
    $connection = Database::getConnection();

    $userRepository = new UserRepository($connection);
    $sessionRepository = new SessionRepository($connection);
    $this->sessionService = new SessionService($sessionRepository, $userRepository);

    $postRepository = new PostRepository($connection);
    $this->postService = new PostService($postRepository);
    
    $this->dataPerPage = $_ENV["DATA_PER_PAGE"];
  }
  
  public function getAll(int $page)
  { 
    $limit = $this->dataPerPage;
    
    try {
      $data["posts"] = $this->postService->showAllWithPagination($page, $limit);
      $data["totalpages"] = $this->postService->countTotalPages($limit);
      $data["page"] = $page;
      View::renderJson($data, 200);
    } catch (ValidationException $exception) {
      View::renderJson($exception->getMessage(), 301);
    }
  }
  
  public function getAllByUser(int $user_id, int $page)
  { 
    $limit = 5;
    $status = 1;
    
    try {
      $data["posts"] = $this->postService->showByUserWithPagination($user_id, $status, $page, $limit);
      $data["totalpages"] = $this->postService->countTotalPagesUser($user_id, $status, $limit);
      View::renderJson($data, 200);
    } catch (ValidationException $exception) {
      View::renderJson($exception->getMessage(), 301);
    }
  }
  
  public function getAllByCategory(string $category, int $page)
  { 
    $limit = $this->dataPerPage;
    
    try {
      $data["posts"] = $this->postService->showByCategoryWithPagination($category, $page, $limit);
      $data["totalpages"] = $this->postService->countTotalPagesCategory($category, $limit);
      $data["page"] = $page;
      View::renderJson($data, 200);
    } catch (ValidationException $exception) {
      View::renderJson($exception->getMessage(), 301);
    }
  }
  
  public function getAllBySearch(string $search, int $page)
  { 
    $limit = $this->dataPerPage;
    
    try {
      $data["posts"] = $this->postService->showBySearchWithPagination($search, $page, $limit);
      $data["totalpages"] = $this->postService->countTotalPagesSearch($search, $limit);
      $data["page"] = $page;
      View::renderJson($data, 200);
    } catch (ValidationException $exception) {
      View::renderJson($exception->getMessage(), 301);
    }
  }

  // ***
  // serve dashboard add post
  // ***
  public function postAdd()
  {
    $user = $this->sessionService->current();
    $request = new PostAddRequest();

    $request->title = $_POST["title"];
    $request->body = $_POST["body"];
    $request->status = $_POST["status"];
    $request->thumbnail = $_FILES["thumbnail"];
    $request->category_id = $_POST["category_id"];
    $request->user_id = $user->id;

    try {
      $post = $this->postService->add($request);
      view::renderJson($post, 200);
    } catch (ValidationException $exception) {
      view::renderJson($exception->getMessage(), 301);
    }
  }

  // ***
  // serve dashboard update post
  // ***
  public function postUpdate()
  {
    $user = $this->sessionService->current();
    $request = new PostUpdateRequest();

    $request->id = $_POST["id"];
    $request->title = $_POST["title"];
    $request->status = $_POST["status"];
    $request->body = $_POST["body"];
    $request->thumbnail = $_FILES["thumbnail"];
    $request->category_id = $_POST["category_id"];
    $request->user_id = $user->id;

    try {
      $post = $this->postService->update($request);
      view::renderJson($post, 200);
    } catch (ValidationException $exception) {
      view::renderJson($exception->getMessage(), 301);
    }
  }
  
  // ***
  // serve dashboard update post
  // ***
  public function postUpdateStatus()
  {
    $user = $this->sessionService->current();
    $request = new PostUpdateStatusRequest();

    $request->id = $_POST["id"];
    $request->status = $_POST["status"];
    $request->user_id = $user->id;

    try {
      $post = $this->postService->updateStatus($request);
      view::renderJson($post, 200);
    } catch (ValidationException $exception) {
      view::renderJson($exception->getMessage(), 301);
    }
  }
  
  
  // ***
  // serve dashboard delete post
  // ***
  public function postDelete()
  {
    $user = $this->sessionService->current();
    $request = new PostDeleteRequest();

    $request->id = $_POST["id"];
    $request->user_id = $user->id;

    try {
      $post = $this->postService->delete($request);
      view::renderJson($post, 200);
    } catch (ValidationException $exception) {
      view::renderJson($exception->getMessage(), 301);
    }
    
  }
  
  
  public function tinymceImageUpload ()
  {
    return $this->postService->tinymceImageUploadValidate();
  }
  
}
