<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\App\Router;
use App\Controller\AuthController;
use App\Controller\HomeController;
use App\Controller\DashboardController;
use App\Controller\AdminController;
use App\Controller\PostController;
use App\Controller\UserController;
use App\Controller\CommentController;
use App\Controller\CategoryController;
use App\Middleware\MustLoginMiddleware;
use App\Middleware\MustNotLoginMiddleware;
use App\Middleware\MustAdminMiddleware;

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();



// view routes

// public view guest 
Router::get('/', HomeController::class, 'index', []);
Router::get('/category/([0-9a-zA-Z]*)', HomeController::class, 'showByCategory', []);
Router::get('/search/([0-9a-zA-Z]*)', HomeController::class, 'showBySearch', []);
Router::get('/show/([0-9]+)/([0-9a-z\-]+)', HomeController::class, 'show', []);

// user dashboard view
Router::get('/dashboard', DashboardController::class, 'index', [MustLoginMiddleware::class]);
Router::get('/dashboard/post/page/([1-9]+)', DashboardController::class, 'viewPostsPublished', [MustLoginMiddleware::class]); 
Router::get('/dashboard/postrequest/page/([1-9]+)', DashboardController::class, 'viewPostsRequest', [MustLoginMiddleware::class]); 
Router::get('/dashboard/postdraft/page/([1-9]+)', DashboardController::class, 'viewPostsDraft', [MustLoginMiddleware::class]); 
Router::get('/dashboard/post/create', DashboardController::class, 'viewCreatePost', [MustLoginMiddleware::class]); 
Router::get('/dashboard/post/edit/([0-9]+)', DashboardController::class, 'viewEditPost', [MustLoginMiddleware::class]); 
Router::get('/dashboard/comments/page/([1-9]+)', DashboardController::class, 'viewComments', [MustLoginMiddleware::class]); 
Router::get('/dashboard/profile/edit', DashboardController::class, 'viewEditProfile', [MustLoginMiddleware::class]);
Router::get('/dashboard/profile/editpassword', DashboardController::class, 'viewEditPassword', [MustLoginMiddleware::class]);

Router::get('/user/register', AuthController::class, 'register', [MustNotLoginMiddleware::class]);
Router::get('/user/login', AuthController::class, 'login', [MustNotLoginMiddleware::class]);
Router::get('/user/logout', AuthController::class, 'logout', []);

Router::get('/admin/dashboard', AdminController::class, 'index', [MustAdminMiddleware::class]); 
Router::get('/admin/posts/page/([1-9]+)', AdminController::class, 'viewAllPosts', [MustAdminMiddleware::class]); 
Router::get('/admin/reqpublish/page/([1-9]+)', AdminController::class, 'viewReqPublish', [MustAdminMiddleware::class]); 
Router::get('/admin/users/page/([1-9]+)', AdminController::class, 'viewAllUsers', [MustAdminMiddleware::class]);
Router::get('/admin/comments/page/([1-9]+)', AdminController::class, 'viewAllComments', [MustAdminMiddleware::class]);
Router::get('/admin/categories', AdminController::class, 'viewAllCategories', [MustAdminMiddleware::class]);

// notfound page
Router::get('/notfound', HomeController::class, 'notFound', []);



// API routes
Router::get('/api/post/page/([1-9]+)', PostController::class, 'showAll', []);
Router::get('/api/post/category/([0-9a-zA-Z]*)/page/([1-9]+)', PostController::class, 'showByCategory', []);
Router::get('/api/post/search/([0-9a-zA-Z]*)/page/([1-9]+)', PostController::class, 'showBySearch', []);
Router::get('/api/post/user/([1-9]+)/page/([1-9]+)', PostController::class, 'showByUser', []);

Router::post('/api/post/create', PostController::class, 'create', [MustLoginMiddleware::class]);
Router::post('/api/post/update', PostController::class, 'update', [MustLoginMiddleware::class]);
Router::post('/api/post/delete', PostController::class, 'delete', [MustLoginMiddleware::class]);
Router::post('/api/post/publish', PostController::class, 'publish', [MustLoginMiddleware::class]);
Router::post('/api/post/approval', PostController::class, 'approval', [MustLoginMiddleware::class]);
Router::post('/api/post/unreqpublish', PostController::class, 'unReqPublish', [MustLoginMiddleware::class]);

Router::post('/api/tinymce/upload/image', PostController::class, 'tinymceImageUpload', [MustLoginMiddleware::class]);

Router::post('/api/user/register', UserController::class, 'register', [MustNotLoginMiddleware::class]);
Router::post('/api/user/login', UserController::class, 'login', [MustNotLoginMiddleware::class]);
Router::post('/api/user/update', UserController::class, 'update', [MustLoginMiddleware::class]);
Router::post('/api/user/updatepassword', UserController::class, 'updatePassword', [MustLoginMiddleware::class]);
Router::post('/api/user/delete', UserController::class, 'delete', [MustLoginMiddleware::class]);

Router::post('/api/comment/create', CommentController::class, 'create', [MustLoginMiddleware::class]);
Router::post('/api/comment/delete', CommentController::class, 'delete', [MustLoginMiddleware::class]);

Router::post('/api/category/create', CategoryController::class, 'create', [MustLoginMiddleware::class]);
Router::post('/api/category/update', CategoryController::class, 'update', [MustLoginMiddleware::class]);

Router::run();