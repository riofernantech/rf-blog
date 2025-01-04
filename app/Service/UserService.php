<?php

namespace App\Service;

use App\Domain\User;
use App\Config\Database;
use App\Helper\Helper;
use App\Model\Users\UserRegisterRequest;
use App\Model\Users\UserRegisterResponse;
use App\Model\Users\UserLoginRequest;
use App\Model\Users\UserLoginResponse;
use App\Model\Users\UserUpdateRequest;
use App\Model\Users\UserUpdateResponse;
use App\Model\Users\UserPasswordUpdateRequest;
use App\Model\Users\UserPasswordUpdateResponse;
use App\Exception\ValidationException;
use App\Repository\UserRepository;

class UserService
{
  private UserRepository $userRepository;

  public function __construct(UserRepository $userRepository)
  {
    $this->userRepository = $userRepository;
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
    self::requestRegisterValidate($request);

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

      $response = new UserRegisterResponse();
      $response->user = $user;
      return $response;
    } catch (\Exception $e) {
      throw $e;
    }
  }

  public function login(UserLoginRequest $request): UserLoginResponse
  {
    self::requestLoginValidate($request);

    $user = $this->userRepository->findByName($request->name);

    if ($user == null) {
      throw new ValidationException("User tidak ada");
    }

    if (password_verify($request->password, $user->password)) {
      $response = new UserLoginResponse();
      $response->user = $user;
      return $response;
    } else {
      throw new ValidationException("Password salah");
    }
  }

  public function updateProfile(UserUpdateRequest $request): UserUpdateResponse 
  {
    self::requestUpdateValidate($request);

    try {
      Database::beginTransaction();
      
      $user = $this->userRepository->findById($request->id);
  
      if ($user == null) {
        throw new ValidationException("User tidak ditemukan");
      }
     
     // if name not change
      if ($request->name == $user->name)
      {
          if (Helper::is_requestImageExist($request->avatar)) {
            Helper::deleteImage([
              "path" => "avatar",
              "name" => $user->avatar
            ]);
            $user->avatar = Helper::generateImageName($request->avatar, "avatar");
            
            $this->userRepository->update($user);
            Database::commitTransaction();
            $response = new UserUpdateResponse();
            $response->user = $user;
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
            if (Helper::is_requestImageExist($request->avatar)) {
              Helper::deleteImage([
                "path" => "avatar",
                "name" => $user->avatar
              ]);
              $user->avatar = Helper::generateImageName($request->avatar, "avatar");
            } 
            $this->userRepository->update($user);
            Database::commitTransaction();
            $response = new UserUpdateResponse();
            $response->user = $user;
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
        $this->requestUserPasswordUpdateValidate($request);

        try {
            Database::beginTransaction();

            $user = $this->userRepository->findById($request->id);
            if ($user == null) {
                throw new ValidationException("User tidak ditemukan");
            }

            if (!password_verify($request->oldPassword, $user->password)) {
                throw new ValidationException("Old password salah");
            }

            $user->password = password_hash($request->newPassword, PASSWORD_BCRYPT);
            $this->userRepository->update($user);

            Database::commitTransaction();

            $response = new UserPasswordUpdateResponse();
            $response->user = $user;
            return $response;
        } catch (\Exception $exception) {
            Database::rollbackTransaction();
            throw $exception;
        }
    }



  // ***
  // request validation
  // ***
  
  private function requestRegisterValidate(UserRegisterRequest $request)
  {
    if ($request->name == null || $request->password == null) {
      throw new ValidationException("Name, Password tidak boleh kosong");
    }
    if (trim($request->name) == "" || trim($request->password) == "") {
      throw new ValidationException("Name, Password tidak boleh kosong");
    }
    // if avatar is send
    if ( Helper::is_requestImageExist($request->avatar) && $request->avatar != null ) {
      $result = Helper::imageUploadValidation($request->avatar);
      if ($result["result"] == false) {
        throw new ValidationException($result["message"]);
      }
    }
  }

  private function requestLoginValidate(UserLoginRequest $request)
  {
    if ($request->name == null || $request->password == null) {
      throw new ValidationException("Nama, Password tidak boleh kosong");
    }
    if (trim($request->name) == "" || trim($request->password) == "") {
      throw new ValidationException("Nama, Password tidak boleh kosong");
    }
  }
  
  private function requestUpdateValidate(UserUpdateRequest $request)
  {
    if ($request->id == null || $request->name == null || trim($request->id) == "" || trim($request->name) == "" ) {
      throw new ValidationException("Nama tidak boleh kosong");
    }
    // if avatar update is send
    if ( Helper::is_requestImageExist($request->avatar) && $request->avatar != null) {
      $result = Helper::imageUploadValidation($request->avatar);
      if ($result["result"] == false) {
        throw new ValidationException($result["message"]);
      }
    }
  }
  
  private function requestUserPasswordUpdateValidate(UserPasswordUpdateRequest $request)
  {
    if ($request->id == null || $request->oldPassword == null || $request->newPassword == null || trim($request->id) == "" || trim($request->oldPassword) == "" || trim($request->newPassword) == "") {
        throw new ValidationException("Password tidak boleh kosong");
    }
  }
  
}
