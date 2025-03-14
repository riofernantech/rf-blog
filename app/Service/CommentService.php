<?php

namespace App\Service;

use App\Config\Database;
use App\Domain\Comment;
use App\Model\Comments\CommentAddRequest;
use App\Model\Comments\CommentAddResponse;
use App\Model\Comments\CommentDeleteRequest;
use App\Model\Comments\CommentDeleteResponse;
use App\Model\Comments\CommentShowAllRequest;
use App\Model\Comments\CommentShowAllResponse;
use App\Model\Comments\CommentShowByUserPostsRequest;
use App\Model\Comments\CommentShowByUserPostsResponse;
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
  // service to show post with pagination
  // ***
  public function showAllWithPagination(CommentShowAllRequest $request): CommentShowAllResponse
  {
    $request->order = strtoupper($request->order);
    if (!in_array($request->order, ['ASC', 'DESC'])) {
      $request->order = 'DESC';
    }

    try {
      $comments = $this->commentRepository->findAllWithPagination($request);
      if ($comments == null) {
        throw new ValidationException("Data tidak ditemukan");
      }

      $totalComments = $this->commentRepository->getTotal();
      $totalPages = ceil($totalComments / $request->limit);
      
      $result = [
        "comments" => $comments,
        "totalpages" => $totalPages,
        "page" => $request->page
      ];

      $response = new CommentShowAllResponse($result);
      return $response;
    } catch (\Exception $e) {
      throw $e;
    }
  }
  
  // ***
  // service to show comments by post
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

  public function showByUserPosts(CommentShowByUserPostsRequest $request): CommentShowByUserPostsResponse
  {
    $request->order = strtoupper($request->order);
    if (!in_array($request->order, ['ASC', 'DESC'])) {
      $request->order = 'DESC';
    }

    try {
      $comments = $this->commentRepository->findByUserPosts($request);
      if ($comments == null) {
        throw new ValidationException("Belum ada komentar");
      }
      $totalComments = $this->commentRepository->getTotalByUserPosts($request->user_id);
      $totalPages = ceil($totalComments / $request->limit);

      $result = [
        "comments" => $comments,
        "totalpages" => $totalPages,
        "page" => $request->page
      ];

      $response = new CommentShowByUserPostsResponse($result);
      return $response;
    } catch (\Exception $e) {
      throw $e;
    }
  }
  
  public function countTotalbyUserPosts(int $user_id)
  {
    return $this->commentRepository->getTotalByUserPosts($user_id);
  }

  // ***
  // service to handle add comment request
  // ***
  public function add(CommentAddRequest $request): CommentAddResponse
  {
    
    try {
      Database::beginTransaction();
      
      $comment = new Comment();
      $comment->date = date("Y-m-d");
      $comment->body = $request->body;
      $comment->post_id = $request->post_id;
      $comment->user_id = $request->user_id;
      
      $this->commentRepository->save($comment);
      
      $response = new CommentAddResponse($comment);
      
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
    
    try {
      Database::beginTransaction();
      
      $comment = $this->commentRepository->findByIdAndUserId($request->id, $request->user_id);
      if ($comment == null) {
        throw new ValidationException("Comment tidak tersedia");
      }
      
      $this->commentRepository->deleteByIdAndUserId($comment);
      
      $response = new CommentDeleteResponse($comment);
      
      Database::commitTransaction();
      return $response;
    } catch (\Exception $e) {
      Database::rollbackTransaction();
      throw $e;
    }
    
  }

  public function deleteByUserPost(CommentDeleteRequest $request): CommentDeleteResponse
  {
    
    try {
      Database::beginTransaction();
      
      $comment = $this->commentRepository->findByUserPost($request->id, $request->user_id);
      if ($comment == null) {
        throw new ValidationException("Comment tidak tersedia");
      }
      
      $this->commentRepository->deleteById($comment);
      
      $response = new CommentDeleteResponse($comment);
      
      Database::commitTransaction();
      return $response;
    } catch (\Exception $e) {
      Database::rollbackTransaction();
      throw $e;
    }
    
  }
  
  
}