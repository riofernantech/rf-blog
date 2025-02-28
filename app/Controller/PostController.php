<?php

namespace App\Controller;

use App\App\View;
use App\Config\Database;
use App\Exception\ValidationException;
use App\Repository\UserRepository;
use App\Repository\SessionRepository;
use App\Repository\PostRepository;
use App\Repository\CommentRepository;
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
    $postRepository = new PostRepository($connection);
    $commentRepository = new CommentRepository($connection);
    
    $this->sessionService = new SessionService($sessionRepository, $userRepository);
    $this->postService = new PostService($postRepository, $commentRepository);
    
    $this->dataPerPage = $_ENV["DATA_PER_PAGE"];
  }
  
  public function getAll(int $page, string $order)
  { 
    $limit = $this->dataPerPage;
    
    try {
      $data = $this->postService->showAllWithPagination($page, $limit, $order)->toArray();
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
      $data = $this->postService->showByUserWithPagination($user_id, $status, $page, $limit)->toArray();
      View::renderJson($data, 200);
    } catch (ValidationException $exception) {
      View::renderJson($exception->getMessage(), 301);
    }
  }
  
  public function getAllByCategory(string $category, int $page)
  { 
    $limit = $this->dataPerPage;
    
    try {
      $data = $this->postService->showByCategoryWithPagination($category, $page, $limit)->toArray();
      View::renderJson($data, 200);
    } catch (ValidationException $exception) {
      View::renderJson($exception->getMessage(), 301);
    }
  }
  
  public function getAllBySearch(string $search, int $page)
  { 
    $limit = $this->dataPerPage;
    
    try {
      $data = $this->postService->showBySearchWithPagination($search, $page, $limit)->toArray();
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
    $request->user_id = $user->id;

    try {
      $request->validate();
      $post = $this->postService->add($request)->toArray();
      view::renderJson($post, 201);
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
    $request->user_id = $user->id;

    try {
      $request->validate();
      $post = $this->postService->update($request)->toArray();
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
    $request->user_id = $user->id;

    try {
      $request->validate();
      $post = $this->postService->updateStatus($request)->toArray();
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
    $request->user_id = $user->id;

    try {
      $request->validate();
      $post = $this->postService->delete($request)->toArray();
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
