<?php

namespace App\Controller;

use App\App\View;
use App\Config\Database;
use App\Exception\ValidationException;
use App\Repository\SessionRepository;
use App\Repository\UserRepository;
use App\Repository\CommentRepository;
use App\Model\Comments\CommentAddRequest;
use App\Model\Comments\CommentDeleteRequest;
use App\Service\SessionService;
use App\Service\CommentService;

class CommentController
{
  private SessionService $sessionService;
  private CommentService $commentService;
  
  public function __construct()
  {
    $connection = Database::getConnection();

    $userRepository = new UserRepository($connection);
    $sessionRepository = new SessionRepository($connection);
    $this->sessionService = new SessionService($sessionRepository, $userRepository);

    $commentRepository = new CommentRepository($connection);
    $this->commentService = new CommentService($commentRepository);
  }
  
  // ***
  // serve add comment
  // ***
  public function postAdd()
  {
    $user = $this->sessionService->current();
    $request = new CommentAddRequest();
    $request->user_id = $user->id;

    try {
      $request->validate();
      $comment = $this->commentService->add($request)->toArray();
      view::renderJson($comment, 200);
    } catch (ValidationException $exception) {
      view::renderJson($exception->getMessage(), 301);
    }
  }
  
  // ***
  // serve delete comment
  // ***
  public function postDelete()
  {
    $user = $this->sessionService->current();
    $request = new CommentDeleteRequest();
    $request->user_id = $user->id;

    try {
      $request->validate();
      $comment = $this->commentService->delete($request)->toArray();
      view::renderJson($comment, 200);
    } catch (ValidationException $exception) {
      view::renderJson($exception->getMessage(), 301);
    }
  }

  // ***
  // serve delete comment that the comment is in your post
  // ***
  public function deleteByUserPost()
  {
    $user = $this->sessionService->current();
    $request = new CommentDeleteRequest();
    $request->user_id = $user->id;

    try {
      $request->validate();
      $comment = $this->commentService->deleteByUserPost($request)->toArray();
      view::renderJson($comment, 200);
    } catch (ValidationException $exception) {
      view::renderJson($exception->getMessage(), 301);
    }
  }
  
}