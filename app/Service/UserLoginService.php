<?php

namespace App\Service;

use App\Model\Users\UserLoginRequest;
use App\Model\Users\UserLoginResponse;
use App\Repository\UserRepository;
use App\Exception\ValidationException;
use App\Helper\Logger;

class UserLoginService
{
    private UserRepository $userRepository;

    public function __construct( UserRepository $userRepository )
    {
      $this->userRepository = $userRepository;
    }

    public function execute(UserLoginRequest $request): UserLoginResponse
    {
        $user = $this->userRepository->findByName($request->name);

        if ($user == null) {
            throw new ValidationException("User atau password salah");
        }

        if (password_verify($request->password, $user->getPassword())) {
            Logger::log()->info('User LogIn', ['username' => $user->getName()]);
            $response = new UserLoginResponse($user, "Login berhasil", 200);
            return $response;
        } else {
            throw new ValidationException("User atau password salah");
        }
    }
}
