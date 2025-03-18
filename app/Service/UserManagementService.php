<?php

namespace App\Service;

use App\Domain\User;
use App\Config\Database;
use App\Helper\Helper;
use App\Model\Users\UserShowAllRequest;
use App\Model\Users\UserShowAllResponse;
use App\Model\Users\UserRegisterRequest;
use App\Model\Users\UserRegisterResponse;
use App\Model\Users\UserLoginRequest;
use App\Model\Users\UserLoginResponse;
use App\Model\Users\UserUpdateRequest;
use App\Model\Users\UserUpdateResponse;
use App\Model\Users\UserPasswordUpdateRequest;
use App\Model\Users\UserPasswordUpdateResponse;
use App\Model\Users\UserDeleteRequest;
use App\Model\Users\UserDeleteResponse;
use App\Exception\ValidationException;
use App\Repository\UserRepository;
use App\Repository\PostRepository;
use App\Repository\CommentRepository;

class UserManagementService
{
  private UserRepository $userRepository;
  private PostRepository $postRepository;
  private CommentRepository $commentRepository;

  public function __construct(
    UserRepository $userRepository,
    PostRepository $postRepository,
    CommentRepository $commentRepository
  )
  {
    $this->userRepository = $userRepository;
    $this->postRepository = $postRepository;
    $this->commentRepository = $commentRepository;
  }

  public function showAllWithPagination(UserShowAllRequest $request): UserShowAllResponse
  {
    $request->order = strtoupper($request->order);
    if (!in_array($request->order, ['ASC', 'DESC'])) {
      $request->order = 'DESC';
    }

    try {
      $users = $this->userRepository->findAllWithPagination($request);
      if ($users == null) {
        throw new ValidationException("Data tidak ditemukan");
      }

      $totalUsers = $this->userRepository->getTotalUsers();
      $totalPages = ceil($totalUsers / $request->limit);
      
      $result = [
        "users" => $users,
        "totalpages" => $totalPages,
        "page" => $request->page
      ];

      $response = new UserShowAllResponse($result);
      return $response;
    } catch (\Exception $e) {
      throw $e;
    }
  }
  
  public function showById(int $id) 
  {
    try {
      $user = $this->userRepository->findById($id);
      if ($user == null) {
        throw new ValidationException("User tidak ditemukan");
      }
      return $user;
    } catch (\Exception $e) {
      throw $e;
    }
  }

  public function register(UserRegisterRequest $request): UserRegisterResponse
  {

    if ($request->password != $request->confirm_password) {
      throw new ValidationException("Confirm password tidak sesuai");
    }

    try {
      $user = $this->userRepository->findByName($request->name);

      if ($user != null) {
        throw new ValidationException("User sudah terdaftar");
      }
      $user = new User();
      $user->name = $request->name;
      $user->password = password_hash($request->password, PASSWORD_BCRYPT);
      $user->avatar = Helper::generateImageName($request->avatar, "avatar");

      $this->userRepository->save($user);

      $user = $this->userRepository->findByName($user->name);

      $response = new UserRegisterResponse($user);
      return $response;
    } catch (\Exception $e) {
      throw $e;
    }
  }

  public function login(UserLoginRequest $request): UserLoginResponse
  {

    $user = $this->userRepository->findByName($request->name);

    if ($user == null) {
      throw new ValidationException("User tidak ada");
    }

    if (password_verify($request->password, $user->password)) {
      $response = new UserLoginResponse($user);
      return $response;
    } else {
      throw new ValidationException("Password salah");
    }
  }

  public function updateProfile(UserUpdateRequest $request): UserUpdateResponse 
  {

    try {
      Database::beginTransaction();
      
      $user = $this->userRepository->findById($request->id);
  
      if ($user == null) {
        throw new ValidationException("User tidak ditemukan");
      }
     
     // if name not change
      if ($request->name == $user->name)
      {
          if ($request->avatar) {
            Helper::deleteImage([
              "path" => "avatar",
              "name" => $user->avatar
            ]);
            $user->avatar = Helper::generateImageName($request->avatar, "avatar");
            
            $this->userRepository->update($user);
            Database::commitTransaction();
            $response = new UserUpdateResponse($user);
            return $response;
          } else {
            throw new ValidationException("Tidak ada yang diubah");
          }
      } 
        else 
      {
          // if name is not available
          $userName = $this->userRepository->findByName($request->name);
          if ($userName != null) {
            throw new ValidationException("Nama telah digunakan");
          } else {
            $user->name = $request->name;
            if ($request->avatar) {
              Helper::deleteImage([
                "path" => "avatar",
                "name" => $user->avatar
              ]);
              $user->avatar = Helper::generateImageName($request->avatar, "avatar");
            } 
            $this->userRepository->update($user);
            Database::commitTransaction();
            $response = new UserUpdateResponse($user);
            return $response;
          }
      }
      
    } catch (\Exception $exception) {
      Database::rollbackTransaction();
      throw new ValidationException($exception->getMessage());
    }
  }
  
  public function updatePassword(UserPasswordUpdateRequest $request): UserPasswordUpdateResponse
  {

        try {
            Database::beginTransaction();

            $user = $this->userRepository->findById($request->id);
            if ($user == null) {
                throw new ValidationException("User tidak ditemukan");
            }

            if (!password_verify($request->oldPassword, $user->password)) {
                throw new ValidationException("Password salah");
            }

            $user->password = password_hash($request->newPassword, PASSWORD_BCRYPT);
            $this->userRepository->update($user);

            Database::commitTransaction();

            $response = new UserPasswordUpdateResponse($user);
            return $response;
        } catch (\Exception $exception) {
            Database::rollbackTransaction();
            throw $exception;
        }
  }

  public function deleteUserAndData(UserDeleteRequest $request): UserDeleteResponse
  {
    $user = $this->userRepository->findById($request->id);

    if ($user == null) {
       throw new ValidationException("User Tidak Ada");
    }

    try {
      Database::beginTransaction();

      // todo

      //  delete comments dari semua posts
      $comments = $this->commentRepository->deleteByUsersPosts($user->id);
      
      //  delete comments by that user
      $comments = $this->commentRepository->deleteByUser($user->id);

      //  find posts by that user
      $posts = $this->postRepository->findByUserId($user->id);
      
      //  delete all posts thumbnail
      if ($posts) {
        foreach ($posts as $post) {
          Helper::deleteImage([
            "path" => "thumbnail",
            "name" => $post->thumbnail
          ]);
        }
      }

      // delete the posts
      $this->postRepository->deleteByUser($user->id);

      //  delete the user
      $user = $this->userRepository->delete($user);
      
      //  delete users avatar
      Helper::deleteImage([
        "path" => "avatar",
        "name" => $user->avatar
      ]);

      //  notification
      //  logger





      Database::commitTransaction();
      $response = new UserDeleteResponse($user);
      return $response;
    } catch (\Throwable $th) {
      Database::rollbackTransaction();
      throw $exception;
    }
  }
}
