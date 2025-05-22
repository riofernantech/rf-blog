<?php

namespace App\Controller;

use App\App\View;
use App\Exception\AppException;
use App\Factories\GetCategoryFactory;
use App\Factories\GetCommentFactory;
use App\Factories\GetPostFactory;
use App\Factories\SessionFactory;
use App\Model\Posts\PostGetByIdAndSlugRequest;
use App\Service\GetCategoryService;
use App\Service\SessionService;
use App\Service\GetCommentService;
use App\Service\GetPostService;

class HomeController
{
  private SessionService $sessionService;
  private GetPostService $getPostService;
  private GetCommentService $getCommentService;
  private GetCategoryService $getCategoryService;

  public function __construct()
  {
    $this->sessionService = SessionFactory::create();
    $this->getPostService = GetPostFactory::create();
    $this->getCommentService = GetCommentFactory::create();
    $this->getCategoryService = GetCategoryFactory::create();
  }

  public function index()
  { 
    $data["title"] = "Home";
    $data["user"] = $this->sessionService->current();
    $data["categories"] = $this->getCategoryService->getAll()->toArray();
    $data["category"] = null;
    $data["search"] = null;

    View::render("public/posts/header", $data);
    View::render("public/posts/index", $data);
  }
  
  public function showByCategory($category)
  { 
    $data["title"] = "Category";
    $data["user"] = $this->sessionService->current();
    $data["categories"] = $this->getCategoryService->getAll()->toArray();
    $data["category"] = $category;
    $data["search"] = null;

    View::render("public/posts/header", $data);
    View::render("public/posts/index", $data);
  }
  
  public function showBySearch($search)
  { 
    $data["title"] = "Search";
    $data["user"] = $this->sessionService->current();
    $data["categories"] = $this->getCategoryService->getAll()->toArray();
    $data["category"] = null;
    $data["search"] = $search;

    View::render("public/posts/header", $data);
    View::render("public/posts/index", $data);
  }

  public function show($post_id, $post_slug)
  {
    $request = new PostGetByIdAndSlugRequest($post_id, $post_slug);

    try {
      $data["title"] = "Show";
      $data["user"] = $this->sessionService->current();
      $data["post"] = $this->getPostService->getByIdAndSlug($request)->toArray();
      $data["categories"] = $this->getCategoryService->getAll()->toArray();
      $data["comments"] = $this->getCommentService->getByPost($data["post"]["id"])->toArray();
      $data["totalComments"] = count($data["comments"]);

      View::render("public/posts/header", $data);
      View::render("public/posts/show", $data);
    } catch (AppException $exception) {
      view::redirect("/");
    }
  }

  public function notFound()
  { 
    View::render("public/notfound/error");
  }
  
}
