<?php

namespace App\Service;

use App\Config\Database;
use App\Domain\Comment;
use App\Model\Comments\CommentAddRequest;
use App\Model\Comments\CommentAddResponse;
use App\Model\Comments\CommentDeleteRequest;
use App\Model\Comments\CommentDeleteResponse;
use App\Repository\CommentRepository;
use App\Exception\ValidationException;

class CommentService
{
  private CommentRepository $commentRepository;

  public function __construct(CommentRepository $commentRepository)
  {
    $this->commentRepository = $commentRepository;
  }
  
  // ***
  // service to show comments by post 
  // load when post choosed
  // return comments
  // ***
  public function showByPost(int $post_id, $relation = TRUE): array
  {
    try {
      $comments = $this->commentRepository->findByPostId($post_id, $relation);
      if ($comments == null) {
        return [];
      }
      return $comments;
    } catch (\Exception $e) {
      throw $e;
    }
  }
  
  // ***
  // service to handle add comment request
  // ***
  public function add(CommentAddRequest $request): CommentAddResponse
  {
    self::validateAddRequest($request);
    
    try {
      Database::beginTransaction();
      
      $comment = new Comment();
      $comment->date = date("Y-m-d");
      $comment->body = $request->body;
      $comment->post_id = $request->post_id;
      $comment->user_id = $request->user_id;
      
      $this->commentRepository->save($comment);
      
      $response = new CommentAddResponse();
      $response->comment = $comment;
      
      Database::commitTransaction();
      return $response;
    } catch (\Exception $e) {
      Database::rollbackTransaction();
      throw $e;
    }
  }
  
  // ***
  // service to handle delete comment request
  // ***
  public function delete(CommentDeleteRequest $request): CommentDeleteResponse
  {
    self::validateDeleteRequest($request);
    
    try {
      Database::beginTransaction();
      
      $comment = $this->commentRepository->findByIdAndUserId($request->id, $request->user_id);
      if ($comment == null) {
        throw new ValidationException("Comment tidak tersedia");
      }
      
      $this->commentRepository->deleteByIdAndUserId($comment);
      
      $response = new CommentDeleteResponse();
      $response->comment = $comment;
      
      Database::commitTransaction();
      return $response;
    } catch (\Exception $e) {
      Database::rollbackTransaction();
      throw $e;
    }
    
  }
  
  private function validateAddRequest($request)
  {
    // if input null
    if (
      $request->body == null ||
      $request->post_id == null ||
      $request->user_id == null
    ) {
      throw new ValidationException("Field tidak boleh kosong");
    }
    // if input empty
    if (
      trim($request->body) == "" ||
      trim($request->post_id) == "" ||
      trim($request->user_id) == ""
    ) {
      throw new ValidationException("Field tidak boleh kosong");
    }
  }
  
  private function validateDeleteRequest($request)
  {
    if (
      $request->id == null ||
      $request->user_id == null ||
      trim($request->id) == "" ||
      trim($request->user_id) == ""
    ) {
      throw new ValidationException("request can not blank");
    }
  }
  
}