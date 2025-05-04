<?php

namespace App\Service;

use App\Domain\User;
use App\Helper\Logger;
use App\Config\Database;
use App\Helper\ImageHelper;
use App\Exception\DomainException;
use App\Exception\ValidationException;
use App\Repository\UserRepository;
use App\Model\Users\UserRegisterRequest;
use App\Model\Users\UserRegisterResponse;

class UserRegisterService
{
    private UserRepository $userRepository;

    public function __construct( UserRepository $userRepository )
    {
      $this->userRepository = $userRepository;
    }

    public function execute(UserRegisterRequest $request): UserRegisterResponse
    {
        if (strlen($request->password) < 8) {
            throw new DomainException("Password minimal 8 karakter");
        }

        if ($request->password != $request->confirm_password) {
            throw new ValidationException("Confirm password tidak sesuai");
        }

        Database::beginTransaction();

        try {
            $user = $this->userRepository->findByName($request->name);

            if ($user != null) {
                throw new ValidationException("User sudah terdaftar");
            }

            $avatar = "default.png";

            if ($request->avatar) {
                $avatar = ImageHelper::generateImageName($request->avatar, "avatar");
            }

            $user = User::register(
                $request->name,
                password_hash($request->password, PASSWORD_BCRYPT),
                $avatar
            );

            $this->userRepository->save($user);

            $user = $this->userRepository->findByName($user->getName());
            
            Database::commitTransaction();

            if ($request->avatar) {
                ImageHelper::uploadImage($request->avatar, 'avatar', $avatar);
            }

            Logger::log()->info('User Registered', ['username' => $user->getName()]);

            return new UserRegisterResponse($user, "User berhasil terdaftar", 200);
        } catch (\Exception $e) {
            Database::rollbackTransaction();
            throw $e;
        }
    }
}