<?php

namespace App\Service;

use App\Config\Database;
use App\Model\Users\UserUpdateRequest;
use App\Model\Users\UserUpdateResponse;
use App\Repository\UserRepository;
use App\Exception\ValidationException;
use App\Exception\NotFoundException;
use App\Helper\ImageHelper;

class UserUpdateService
{
    private UserRepository $userRepository;

    public function __construct( UserRepository $userRepository )
    {
      $this->userRepository = $userRepository;
    }

    private function handleAvatarUpdate($user, $newAvatar): ?string
    {
        $oldAvatar = $user->getAvatar();
        $avatar = ImageHelper::generateImageName($newAvatar);
        $user->setAvatar($avatar);

        ImageHelper::uploadImage($newAvatar, 'avatar', $avatar);

        if ($oldAvatar) {
            ImageHelper::deleteImage(["path" => "avatar", "name" => $oldAvatar]);
        }

        return $avatar;
    }

    public function execute(UserUpdateRequest $request): UserUpdateResponse
    {
        try {
            Database::beginTransaction();

            $user = $this->userRepository->findById($request->userId);

            if ($user === null) {
                throw new NotFoundException("User tidak ditemukan");
            }

            if ($request->name === $user->getName() && !$request->avatar) {
                throw new ValidationException("Tidak ada yang diubah");
            }

            if ($request->name != $user->getName()) {
                $userName = $this->userRepository->findByName($request->name);
                
                if ($userName && $userName->getId() !== $user->getId()) {
                    throw new ValidationException("Nama telah digunakan");
                }

                $user->setName($request->name);
            }

            if ($request->avatar) {
                $this->handleAvatarUpdate($user, $request->avatar);
            }

            $this->userRepository->update($user);
            Database::commitTransaction();

            return new UserUpdateResponse($user, "Berhasil memperbarui user", 200);
        } catch (\Exception $e) {
            Database::rollbackTransaction();
            throw $e;
        }
    }

    /*
    public function execute(UserUpdateRequest $request): UserUpdateResponse 
    {
        try {
            Database::beginTransaction();
            
            $user = $this->userRepository->findById($request->userId);
        
            if ($user === null) {
                throw new NotFoundException("User tidak ditemukan");
            }
            
            // if name not change
            if ($request->name == $user->getName())
            {
                if ($request->avatar) {
                    $oldAvatar = $user->getAvatar();

                    $avatar = ImageHelper::generateImageName($request->avatar); 
                    $user->setAvatar($avatar);
                    
                    $this->userRepository->update($user);
                    
                    Database::commitTransaction();
                    
                    ImageHelper::uploadImage($request->avatar, 'avatar', $avatar);
                    ImageHelper::deleteImage([ "path" => "avatar", "name" => $oldAvatar ]);
                    
                    return new UserUpdateResponse($user, "Berhasil mengupdate user", 200);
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

                    $oldAvatar = null;

                    if ($request->avatar) {
                        $oldAvatar = $user->getAvatar();
                        $avatar = ImageHelper::generateImageName($request->avatar); 
                        $user->setAvatar($avatar);
                    } 

                    $this->userRepository->update($user);

                    Database::commitTransaction(); 

                    if ($request->avatar) { 
                        ImageHelper::uploadImage($request->avatar, 'avatar', $avatar);
                        ImageHelper::deleteImage([ "path" => "avatar", "name" => $oldAvatar ]);
                    }

                    return new UserUpdateResponse($user, "Berhasil mengupdate user", 200);
                }
            }
            
        } catch (\Exception $e) {
            Database::rollbackTransaction();
            throw $e;
        }
    }
    */
}
