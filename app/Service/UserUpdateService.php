<?php

namespace App\Service;

use App\Config\Database;
use App\Helper\Helper;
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
                    
                    return new UserUpdateResponse($user);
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

                    return new UserUpdateResponse($user);
                }
            }
            
        } catch (\Exception $e) {
            Database::rollbackTransaction();
            throw $e;
        }
    }
}
