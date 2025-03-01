<?php

namespace App\Service;

use App\Config\Database;
use App\Domain\Post;
use App\Model\Posts\PostShowAllRequest;
use App\Model\Posts\PostShowAllResponse;
use App\Model\Posts\PostShowByCategoryRequest;
use App\Model\Posts\PostShowByCategoryResponse;
use App\Model\Posts\PostShowBySearchRequest;
use App\Model\Posts\PostShowBySearchResponse;
use App\Model\Posts\PostShowByUserRequest;
use App\Model\Posts\PostShowByUserResponse;
use App\Model\Posts\PostAddRequest;
use App\Model\Posts\PostAddResponse;
use App\Model\Posts\PostUpdateRequest;
use App\Model\Posts\PostUpdateResponse;
use App\Model\Posts\PostUpdateStatusRequest;
use App\Model\Posts\PostUpdateStatusResponse;
use App\Model\Posts\PostDeleteRequest;
use App\Model\Posts\PostDeleteResponse;
use App\Exception\ValidationException;
use App\Repository\PostRepository;
use App\Repository\CommentRepository;
use App\Helper\Helper;

class PostService
{
  private PostRepository $postRepository;
  private CommentRepository $commentRepository;

  public function __construct(PostRepository $postRepository, CommentRepository $commentRepository)
  {
    $this->postRepository = $postRepository;
    $this->commentRepository = $commentRepository;
  }
  
  // ***
  // service to show post with pagination
  // ***
  public function showAllWithPagination(PostShowAllRequest $request): PostShowAllResponse
  {
    $request->order = strtoupper($request->order);
    if (!in_array($request->order, ['ASC', 'DESC'])) {
      $request->order = 'DESC';
    }

    try {
      $posts = $this->postRepository->findAllWithPagination($request);
      if ($posts == null) {
        throw new ValidationException("Data tidak ditemukan");
      }

      $totalPosts = $this->postRepository->getTotalPosts();
      $totalPages = ceil($totalPosts / $request->limit);
      
      $result = [
        "posts" => $posts,
        "totalpages" => $totalPages,
        "page" => $request->page
      ];

      $response = new PostShowAllResponse($result);
      return $response;
    } catch (\Exception $e) {
      throw $e;
    }
  }
  
  public function showByCategoryWithPagination(PostShowByCategoryRequest $request): PostShowByCategoryResponse
  {
    $request->order = strtoupper($request->order);
    if (!in_array($request->order, ['ASC', 'DESC'])) {
      $request->order = 'DESC';
    }

    try {
      $posts = $this->postRepository->findByCategoryWithPagination($request);
      if ($posts == null) {
        throw new ValidationException("Data tidak ditemukan");
      }

      $totalPosts = $this->postRepository->getTotalPostsCategory($request->category);
      $totalPages = ceil($totalPosts / $request->limit);

      $result = [
        "category" => $request->category,
        "posts" => $posts,
        "totalpages" => $totalPages,
        "page" => $request->page
      ];

      $response = new PostShowByCategoryResponse($result);
      return $response;

    } catch (\Exception $e) {
      throw $e;
    }
  }
  
  public function showBySearchWithPagination(PostShowBySearchRequest $request): PostShowBySearchResponse
  {
    $request->order = strtoupper($request->order);
    if (!in_array($request->order, ['ASC', 'DESC'])) {
      $request->order = 'DESC';
    }
    
    try {
      $posts = $this->postRepository->findBySearchWithPagination($request);
      if ($posts == null) {
        throw new ValidationException("Data tidak ditemukan");
      }

      $totalPosts = $this->postRepository->getTotalPostsSearch($request->search);
      $totalPages = ceil($totalPosts / $request->limit);

       $result = [
        "search" => $request->search,
        "posts" => $posts,
        "totalpages" => $totalPages,
        "page" => $request->page
      ];

      $response = new PostShowBySearchResponse($result);
      return $response;
    } catch (\Exception $e) {
      throw $e;
    }
  }
  
  public function showByUserWithPagination(PostShowByUserRequest $request): PostShowByUserResponse
  {
    $request->order = strtoupper($request->order);
    if (!in_array($request->order, ['ASC', 'DESC'])) {
      $request->order = 'DESC';
    }

    try {
      $posts = $this->postRepository->findByUserIdWithPagination($request);
      if ($posts == null) {
        throw new ValidationException("Tidak ada postingan");
      }

      $totalPosts = $this->postRepository->getTotalPostsUser($request->user_id, $request->status);
      $totalPages = ceil($totalPosts / $request->limit);

      $result = [
        "user_id" => $request->user_id,
        "posts" => $posts,
        "totalpages" => $totalPages,
        "page" => $request->page
      ];

      $response = new PostShowByUserResponse($result);
      return $response;

    } catch (\Exception $e) {
      throw $e;
    }
  }
  
  public function countTotalUserPosts(int $user_id, string $status)
  {
    return $this->postRepository->getTotalPostsUser($user_id, $status);
  }
  
  // ***
  // service to show post by id and user_id for users
  // specialy for users when they want to edit post
  // return single post
  // ***
  public function showByIdAndUser(int $id, int $user_id)
  {
    try {
      $post = $this->postRepository->findByIdAndUserId($id, $user_id);
      if ($post == null) {
        throw new ValidationException("Post tidak ditemukan");
      }
      return $post;
    } catch (\Exception $e) {
      throw $e;
    }
  }
  
  // ***
  // service to show post by id and slug for guest
  // specialy for show post when guest click the post
  // return single post
  // ***
  public function showByIdAndSlug(int $id, string $slug, $relation = TRUE)
  {
    try {
      $post = $this->postRepository->findByIdAndSlug($id, $slug, $relation);
      if ($post == null) {
        throw new ValidationException("Post tidak ditemukan");
      }
      return $post;
    } catch (\Exception $e) {
      throw $e;
    }
  }

  // ***
  // service to handle add post request
  // ***
  public function add(PostAddRequest $request): PostAddResponse
  {
    
    try {
      Database::beginTransaction();
      
      $post = new Post();
      $post->created_at = date("Y-m-d H:i:s");
      $post->updated_at = date("Y-m-d H:i:s");
      $post->title = $request->title;
      $post->status = $request->status;
      $post->body = $request->body;
      $post->thumbnail = Helper::generateImageName($request->thumbnail, "thumbnail");
      $post->slug = Helper::generateSlug($request->title);
      $post->tags = $request->tags ?? [];
      $post->category_id = $request->category_id;
      $post->user_id = $request->user_id;
      
      $this->postRepository->save($post);
      
      $post->body = "";
      
      $response = new PostAddResponse($post);
      
      Database::commitTransaction();
      return $response;
    } catch (\Exception $e) {
      Database::rollbackTransaction();
      throw $e;
    }
  }

  // ***
  // service to handle update post request
  // ***
  public function update(PostUpdateRequest $request): PostUpdateResponse
  {
    
    try {
      Database::beginTransaction();
      
      $post = $this->postRepository->findByIdAndUserId($request->id, $request->user_id);
      if ($post == null) {
        throw new ValidationException("Post tidak tersedia");
      }
      
      if ($request->thumbnail) {
        Helper::deleteImage([
          "path" => "thumbnail",
          "name" => $post->thumbnail
        ]);
        $post->thumbnail = Helper::generateImageName($request->thumbnail, "thumbnail");
      }

      if ($request->tags) {
         $post->tags = $request->tags;
      }
      
      $post->updated_at = date("Y-m-d H:i:s");
      $post->title = $request->title;
      $post->status = $request->status;
      $post->body = $request->body;
      $post->slug = Helper::generateSlug($post->title);
      $post->category_id = $request->category_id;
     
      $this->postRepository->update($post);
      
      $post->body = "";
      
      $response = new PostUpdateResponse($post);
      
      Database::commitTransaction();
      return $response;
    } catch (\Exception $e) {
      Database::rollbackTransaction();
      throw $e;
    }
  }
  
  // ***
  // service to handle update status post request
  // ***
  public function updateStatus(PostUpdateStatusRequest $request): PostUpdateStatusResponse
  {
    
    try {
      Database::beginTransaction();
      
      $post = $this->postRepository->findByIdAndUserId($request->id, $request->user_id);
      if ($post == null) {
        throw new ValidationException("Post tidak tersedia");
      }
      
      $post->status = $request->status;
     
      $this->postRepository->updateStatus($post);
      
      $response = new PostUpdateStatusResponse($post);
      
      Database::commitTransaction();
      return $response;
    } catch (\Exception $e) {
      Database::rollbackTransaction();
      throw $e;
    }
  }
  
  /* 
  service to handle delete post request
  */
  public function delete(PostDeleteRequest $request): PostDeleteResponse
  {
    
    try {
      Database::beginTransaction();
      
      $post = $this->postRepository->findByIdAndUserId($request->id, $request->user_id);
      if ($post == null) {
        throw new ValidationException("Post tidak tersedia");
      }
      
      $this->commentRepository->deleteByPostId($post->id);
      $this->postRepository->deleteByIdAndUserId($post);
      
      Helper::deleteImage([
        "path" => "thumbnail",
        "name" => $post->thumbnail
      ]);
      
      $post->body = "";
      
      $response = new PostDeleteResponse($post);
      
      Database::commitTransaction();
      return $response;
    } catch (\Exception $e) {
      Database::rollbackTransaction();
      throw $e;
    }
    
  }
  
  
  /* 
  validate image tinymce editor
  */
  
  public function tinymceImageUploadValidate()
  {
    
    $accepted_origins = array("http://localhost:8000");
    
    if (isset($_SERVER['HTTP_ORIGIN'])) {
      // same-origin requests won't set an origin. If the origin is set, it must be valid.
      if (in_array($_SERVER['HTTP_ORIGIN'], $accepted_origins)) {
        header('Access-Control-Allow-Origin: ' . $_SERVER['HTTP_ORIGIN']);
      } else {
        header("HTTP/1.1 403 Origin Denied");
        return;
      }
    }
    
      // Don't attempt to process the upload on an OPTIONS request
    if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
      header("Access-Control-Allow-Methods: POST, OPTIONS");
      return;
    }
    
    reset ($_FILES);
    $temp = current($_FILES);
    if (is_uploaded_file($temp['tmp_name'])){
      // Sanitize input
      if (preg_match("/([^\w\s\d\-_~,;:\[\]\(\).])|([\.]{2,})/", $temp['name'])) {
          header("HTTP/1.1 400 Invalid file name.");
          return;
      }
      // verify size 
      if ($temp["size"] > 5000000) {
          header("HTTP/1.1 400 Ukuran gambar maksimal 5 MB .");
          return;
      }
      // Verify extension
      if (!in_array(strtolower(pathinfo($temp['name'], PATHINFO_EXTENSION)), array("gif", "jpg", "png"))) {
          header("HTTP/1.1 400 Invalid extension.");
          return;
      }
      // Accept upload if there was no origin, or if it is an accepted origin
      $filetowrite = "./assets/image/tinymce/" . $temp['name'];
      move_uploaded_file($temp['tmp_name'], $filetowrite);
      
      // Determine the base URL
      // $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] == 'on' ? "https://" : "http://";
      // $baseurl = $protocol . $_SERVER["HTTP_HOST"] . rtrim(dirname($_SERVER['REQUEST_URI']), "/") . "/";
      
      // Respond to the successful upload with JSON.
      // Use a location key to specify the path to the saved image resource.
      // { location : '/your/uploaded/image/file'}
      echo json_encode(["location" => "http://localhost:8000/" . $filetowrite ]);
    } else {
      // Notify editor that the upload failed
      header("HTTP/1.1 500 Server Error");
    }
    
  }
  
}