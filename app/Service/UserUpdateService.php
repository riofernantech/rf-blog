<?php

namespace App\Service;

use App\Config\Database;
use App\Helper\Helper;
use App\Model\Users\UserUpdateRequest;
use App\Model\Users\UserUpdateResponse;
use App\Repository\UserRepository;
use App\Exception\ValidationException;
use App\Exception\NotFoundException;

class UserUpdateService
{
    private UserRepository $userRepository;

    public function __construct( UserRepository $userRepository )
    {
      $this->userRepository = $userRepository;
    }

    public function updateProfile(UserUpdateRequest $request): UserUpdateResponse 
    {

        try {
            Database::beginTransaction();
            
            $user = $this->userRepository->findById($request->userId);
        
            if ($user == null) {
                throw new NotFoundException("User tidak ditemukan");
            }
            
            // if name not change
            if ($request->name == $user->getName())
            {
                if ($request->avatar) {
                    Helper::deleteImage([
                        "path" => "avatar",
                        "name" => $user->getAvatar()
                    ]);
                    $user->setAvatar(Helper::generateImageName($request->avatar, "avatar"));
                    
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
                    $user->setName($request->name);
                    if ($request->avatar) {
                        Helper::deleteImage([
                            "path" => "avatar",
                            "name" => $user->getAvatar()
                        ]);
                        $user->setAvatar(Helper::generateImageName($request->avatar, "avatar"));
                    } 
                    $this->userRepository->update($user);
                    Database::commitTransaction();
                    $response = new UserUpdateResponse($user);
                    return $response;
                }
            }
            
        } catch (\Exception $e) {
            Database::rollbackTransaction();
            throw $e;
        }
    }
}
