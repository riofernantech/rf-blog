<?php

namespace App\Service;

use App\Config\Database;
use App\Domain\Post;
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
use App\Helper\Helper;

class PostService
{
  private PostRepository $postRepository;

  public function __construct(PostRepository $postRepository)
  {
    $this->postRepository = $postRepository;
  }
  
  // ***
  // service to show post with pagination
  // ***
  public function showAllWithPagination(int $page, int $limit)
  {
    $offset = ($page - 1) * $limit;
    try {
      $posts = $this->postRepository->findAllWithPagination($limit, $offset);
      if ($posts == null) {
        throw new ValidationException("Data tidak ditemukan");
      }
      return $posts;
    } catch (\Exception $e) {
      throw $e;
    }
  }
  
  public function countTotalPages(int $limit)
  {
    $totalPosts = $this->postRepository->getTotalPosts();
    $totalPages = ceil($totalPosts / $limit);
    
    return $totalPages;
  }
  
  public function showByCategoryWithPagination(string $category, int $page, int $limit)
  {
    $offset = ($page - 1) * $limit;
    try {
      $posts = $this->postRepository->findByCategoryWithPagination($category, $limit, $offset);
      if ($posts == null) {
        throw new ValidationException("Data tidak ditemukan");
      }
      return $posts;
    } catch (\Exception $e) {
      throw $e;
    }
  }
  
  public function countTotalPagesCategory(string $category, int $limit)
  {
    $totalPosts = $this->postRepository->getTotalPostsCategory($category);
    $totalPages = ceil($totalPosts / $limit);
    
    return $totalPages;
  }
  
  public function showBySearchWithPagination(string $search, int $page, int $limit)
  {
    $offset = ($page - 1) * $limit;
    try {
      $posts = $this->postRepository->findBySearchWithPagination($search, $limit, $offset);
      if ($posts == null) {
        throw new ValidationException("Data tidak ditemukan");
      }
      return $posts;
    } catch (\Exception $e) {
      throw $e;
    }
  }
  
  public function countTotalPagesSearch(string $search, int $limit)
  {
    $totalPosts = $this->postRepository->getTotalPostsSearch($search);
    $totalPages = ceil($totalPosts / $limit);
    
    return $totalPages;
  }
  
  public function showByUserWithPagination(int $user_id, int $status, int $page, int $limit)
  {
    $offset = ($page - 1) * $limit;
    try {
      $posts = $this->postRepository->findByUserIdWithPagination($user_id, $status, $limit, $offset);
      if ($posts == null) {
        throw new ValidationException("Tidak ada postingan");
      }
      return $posts;
    } catch (\Exception $e) {
      throw $e;
    }
  }
  
  public function countTotalPagesUser(string $user_id, string $status, int $limit)
  {
    $totalPosts = $this->postRepository->getTotalPostsUser($user_id, $status);
    $totalPages = ceil($totalPosts / $limit);
    
    return $totalPages;
  }
  
  public function countTotalUserPosts(string $user_id, string $status)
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
    self::requestPostValidate($request);
    
    try {
      Database::beginTransaction();
      
      $post = new Post();
      $post->date = date("Y-m-d");
      $post->title = $request->title;
      $post->status = $request->status;
      $post->body = $request->body;
      $post->thumbnail = Helper::generateImageName($request->thumbnail, "thumbnail");
      $post->slug = Helper::generateSlug($request->title);
      $post->category_id = $request->category_id;
      $post->user_id = $request->user_id;
      
      $this->postRepository->save($post);
      
      $post->body = "";
      
      $response = new PostAddResponse();
      $response->post = $post;
      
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
    
    self::requestPostValidate($request);
    
    try {
      Database::beginTransaction();
      
      $post = $this->postRepository->findByIdAndUserId($request->id, $request->user_id);
      if ($post == null) {
        throw new ValidationException("Post tidak tersedia");
      }
      
      if (Helper::is_requestImageExist($request->thumbnail)) {
        Helper::deleteImage([
          "path" => "thumbnail",
          "name" => $post->thumbnail
        ]);
        $post->thumbnail = Helper::generateImageName($request->thumbnail, "thumbnail");
      }
      
      $post->date = date("Y-m-d");
      $post->title = $request->title;
      $post->status = $request->status;
      $post->body = $request->body;
      $post->slug = Helper::generateSlug($post->title);
      $post->category_id = $request->category_id;
      $post->user_id = $request->user_id;
     
      $this->postRepository->update($post);
      
      $post->body = "";
      
      $response = new PostUpdateResponse();
      $response->post = $post;
      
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
    self::requestUpdateStatusValidate($request);
    
    try {
      Database::beginTransaction();
      
      $post = $this->postRepository->findByIdAndUserId($request->id, $request->user_id);
      if ($post == null) {
        throw new ValidationException("Post tidak tersedia");
      }
      
      $post->status = $request->status;
     
      $this->postRepository->updateStatus($post);
      
      $response = new PostUpdateStatusResponse();
      $response->post = $post;
      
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
    self::requestDeleteValidate($request);
    
    try {
      Database::beginTransaction();
      
      $post = $this->postRepository->findByIdAndUserId($request->id, $request->user_id);
      if ($post == null) {
        throw new ValidationException("Post tidak tersedia");
      }
      
      $post->id = $request->id;
      $post->user_id = $request->user_id;
      
      $this->postRepository->deleteByIdAndUserId($post);
      
      Helper::deleteImage([
        "path" => "thumbnail",
        "name" => $post->thumbnail
      ]);
      
      $post->body = "";
      
      $response = new PostDeleteResponse();
      $response->post = $post;
      
      Database::commitTransaction();
      return $response;
    } catch (\Exception $e) {
      Database::rollbackTransaction();
      throw $e;
    }
    
  }
  
  
  /* 
  validate request
  */
  private function requestPostValidate($request)
  {
    if (
      $request->title == null ||
      $request->body == null ||
      $request->category_id == null ||
      $request->user_id == null
    ) {
      throw new ValidationException("Title, Isi, kategori tidak boleh kosong");
    }
    
    if (
      trim($request->title) == "" ||
      trim($request->body) == "" ||
      trim($request->category_id) == "" ||
      trim($request->user_id) == ""
    ) {
      throw new ValidationException("Title, Isi, kategori tidak boleh kosong");
    }
    
    if ($request->status != 1 && $request->status != 0) {
      throw new ValidationException("Masukan parameter dengan benar");
    }
    // if thumbnail is send
    if ( Helper::is_requestImageExist($request->thumbnail) && $request->thumbnail != null ) {
      $result = Helper::imageUploadValidation($request->thumbnail);
      if ($result["result"] == FALSE) {
        throw new ValidationException($result["message"]);
      }
    }
  }
  
  private function requestUpdateStatusValidate(PostUpdateStatusRequest $request)
  {
    if ($request->user_id == null || $request->id == null) {
      throw new ValidationException("Field tidak boleh kosong");
    }
    if (trim($request->user_id) == "" || trim($request->id) == "" ) {
      throw new ValidationException("Field tidak boleh kosong");
    }
    if ($request->status !== 1 && $request->status !== 0) {
      throw new ValidationException("Masukan parameter dengan benar");
    }
  }
  
  private function requestDeleteValidate(PostDeleteRequest $request)
  {
    if ($request->user_id == null || $request->id == null) {
      throw new ValidationException("Field tidak boleh kosong");
    }
    if (trim($request->user_id) == "" || trim($request->id) == "") {
      throw new ValidationException("Field tidak boleh kosong");
    }
  }
  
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

