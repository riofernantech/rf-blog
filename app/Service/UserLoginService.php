<?php

namespace App\Service;

use App\Repository\UserRepository;
use App\Exception\ValidationException;
use App\Helper\Logger;
use App\Model\Users\UserRes;
use App\Model\Users\UserLoginReq;

class UserLoginService
{
    private UserRepository $userRepository;

    public function __construct( UserRepository $userRepository )
    {
      $this->userRepository = $userRepository;
    }

    public function execute(UserLoginReq $request): UserRes
    {
        $user = $this->userRepository->findByName($request->name);

        if ($user == null) {
            throw new ValidationException("User atau password salah");
        }

        if (password_verify($request->password, $user->getPassword())) {
            Logger::log()->info('User LogIn', ['username' => $user->getName()]);
            return new UserRes($user, "Login berhasil", 200);
        } else {
            throw new ValidationException("User atau password salah");
        }
    }
}
