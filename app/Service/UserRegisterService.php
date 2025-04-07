<?php

namespace App\Service;

use App\Domain\User;
use App\Config\Database;
use App\Helper\Helper;
use App\Model\Users\UserRegisterRequest;
use App\Model\Users\UserRegisterResponse;
use App\Repository\UserRepository;
use App\Exception\ValidationException;
use App\Exception\DomainException;
use App\Helper\Logger;

class UserRegisterService
{
    private UserRepository $userRepository;

    public function __construct( UserRepository $userRepository )
    {
      $this->userRepository = $userRepository;
    }

    public function register(UserRegisterRequest $request): UserRegisterResponse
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

            $user = User::register(
                $request->name,
                password_hash($request->password, PASSWORD_BCRYPT),
                Helper::generateImageName($request->avatar, "avatar")
            );

            $this->userRepository->save($user);

            $user = $this->userRepository->findByName($user->getName());

            Logger::log()->info('User Registered', ['username' => $user->getName()]);

            $response = new UserRegisterResponse($user);

            Database::commitTransaction();

            return $response;
        } catch (\Exception $e) {
            Database::rollbackTransaction();
            throw $e;
        }
    }
}