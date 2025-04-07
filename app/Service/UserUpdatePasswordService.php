<?php

namespace App\Service;

use App\Config\Database;
use App\Repository\UserRepository;
use App\Exception\NotFoundException;
use App\Exception\ValidationException;
use App\Model\Users\UserPasswordUpdateRequest;
use App\Model\Users\UserPasswordUpdateResponse;
use App\Exception\DomainException;

class UserUpdatePasswordService
{
    private UserRepository $userRepository;

    public function __construct( UserRepository $userRepository )
    {
      $this->userRepository = $userRepository;
    }

    public function updatePassword(UserPasswordUpdateRequest $request): UserPasswordUpdateResponse
    {
        try {
            Database::beginTransaction();

            $user = $this->userRepository->findById($request->userId);
            if ($user == null) {
                throw new NotFoundException("User tidak ditemukan");
            }
       
            if (!password_verify($request->oldPassword, $user->getPassword())) {
                throw new ValidationException("Password salah");
            }

            if (strlen($request->newPassword) < 8) {
                throw new DomainException("Password baru minimal 8 karakter");
            }

            $user->setPassword(password_hash($request->newPassword, PASSWORD_BCRYPT));
            $this->userRepository->update($user);

            Database::commitTransaction();
            $response = new UserPasswordUpdateResponse($user);
            return $response;
        } catch (\Exception $e) {
            Database::rollbackTransaction();
            throw $e;
        }
    }
}