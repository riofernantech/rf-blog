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

Router::get('/admin/dashboard', AdminController::class, 'index', []); 
Router::get('/admin/posts/page/([1-9]+)', AdminController::class, 'viewAllPosts', []); 
Router::get('/admin/reqpublish/page/([1-9]+)', AdminController::class, 'viewReqPublish', []); 
Router::get('/admin/users/page/([1-9]+)', AdminController::class, 'viewAllUsers', []);
Router::get('/admin/comments/page/([1-9]+)', AdminController::class, 'viewAllComments', []);
Router::get('/admin/categories', AdminController::class, 'viewAllCategories', []);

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

/*

// public view guest 
Router::get('/', HomeController::class, 'index', []);
Router::get('/category/([0-9a-z\-]+)', HomeController::class, 'showByCategory', []);
Router::get('/search/([0-9a-zA-Z]*)', HomeController::class, 'showBySearch', []);
Router::get('/show/([0-9]+)/([0-9a-z\-]+)', HomeController::class, 'show', []);

// user auth view 
Router::get('/users/register', AuthController::class, 'register', [MustNotLoginMiddleware::class]);
Router::get('/users/login', AuthController::class, 'login', [MustNotLoginMiddleware::class]);
Router::get('/users/logout', AuthController::class, 'logout', []);

// user dashboard view
Router::get('/dashboard', DashboardController::class, 'index', [MustLoginMiddleware::class]);
Router::get('/dashboard/post/page/([1-9]+)', DashboardController::class, 'viewPosts', [MustLoginMiddleware::class]); 
Router::get('/dashboard/postdraft/page/([1-9]+)', DashboardController::class, 'viewDrafts', [MustLoginMiddleware::class]); 
Router::get('/dashboard/post/create', DashboardController::class, 'viewCreatePost', [MustLoginMiddleware::class]); 
Router::get('/dashboard/post/edit/([0-9]+)', DashboardController::class, 'viewEditPost', [MustLoginMiddleware::class]); 
Router::get('/dashboard/comments/page/([1-9]+)', DashboardController::class, 'viewComments', [MustLoginMiddleware::class]); 
Router::get('/dashboard/profile/edit', DashboardController::class, 'viewEditProfile', [MustLoginMiddleware::class]);
Router::get('/dashboard/profile/editpassword', DashboardController::class, 'viewEditPassword', [MustLoginMiddleware::class]);

// admin dashboard view
Router::get('/admin/dashboard', AdminController::class, 'index', []);
Router::get('/admin/post/page/([1-9]+)', AdminController::class, 'viewPosts', []); 
Router::get('/admin/postdraft/page/([1-9]+)', AdminController::class, 'viewDrafts', []); 
Router::get('/admin/post/create', AdminController::class, 'viewCreatePost', []); 
Router::get('/admin/post/edit/([0-9]+)', AdminController::class, 'viewEditPost', []); 
Router::get('/admin/comments/page/([1-9]+)', AdminController::class, 'viewComments', []); 
Router::get('/admin/profile/edit', AdminController::class, 'viewEditProfile', []);
Router::get('/admin/profile/editpassword', AdminController::class, 'viewEditPassword', []);

Router::get('/admin/management/posts/page/([1-9]+)', AdminController::class, 'viewAllPosts', []); 
Router::get('/admin/management/users/page/([1-9]+)', AdminController::class, 'viewAllUsers', []);
Router::get('/admin/management/comments/page/([1-9]+)', AdminController::class, 'viewAllComments', []);




// notfound page
Router::get('/notfound', HomeController::class, 'notFound', []);

// ***
// all routes below are return array json for response
// ***

// post serve
Router::get('/api/page/([1-9]+)/order/([a-zA-Z]+)', PostController::class, 'getAll', []);
Router::get('/api/user/([1-9]+)/page/([1-9]+)', PostController::class, 'getAllByUser', []);
Router::get('/api/category/([0-9a-z\-]+)/page/([1-9]+)/order/([a-zA-Z]+)', PostController::class, 'getAllByCategory', []);
Router::get('/api/search/([0-9a-zA-Z]*)/page/([1-9]+)/order/([a-zA-Z]+)', PostController::class, 'getAllBySearch', []);
Router::post('/api/post/add', PostController::class, 'postAdd', [MustLoginMiddleware::class]);
Router::post('/api/post/update', PostController::class, 'postUpdate', [MustLoginMiddleware::class]);
Router::post('/api/post/updatestatus', PostController::class, 'postUpdateStatus', [MustLoginMiddleware::class]);
Router::post('/api/post/delete', PostController::class, 'postDelete', [MustLoginMiddleware::class]);
Router::post('/api/tinymce/upload/image', PostController::class, 'tinymceImageUpload', [MustLoginMiddleware::class]);

// user serve
Router::post('/api/users/register', UserController::class, 'register', [MustNotLoginMiddleware::class]);
Router::post('/api/users/login', UserController::class, 'postLogin', [MustNotLoginMiddleware::class]);
Router::post('/api/user/edit', UserController::class, 'postUpdate', [MustLoginMiddleware::class]);
Router::post('/api/user/editpassword', UserController::class, 'postUpdatePassword', [MustLoginMiddleware::class]);
Router::post('/api/user/delete', UserController::class, 'postDelete', []);

// comment serve
Router::post('/api/comment/add', CommentController::class, 'postAdd', [MustLoginMiddleware::class]);
Router::post('/api/comment/delete', CommentController::class, 'postDelete', [MustLoginMiddleware::class]);
Router::post('/api/comment/deletebypost', CommentController::class, 'deleteByUserPost', [MustLoginMiddleware::class]);


Router::run();

*/