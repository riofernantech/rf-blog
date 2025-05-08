<?php

namespace App\Service;

use App\Repository\UserRepository;
use App\Exception\ValidationException;
use App\Model\Users\UserGetAllRequest;
use App\Model\Users\UserGetAllResponse;

class GetUserService
{

    private UserRepository $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }
    
    /**
     * @param UserGetAllRequest $request
     * @return UserGetAllResponse
     * @throws \Exception
     */
    public function getAllPagination(UserGetAllRequest $request): UserGetAllResponse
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
            $totalPages = (int) ceil($totalUsers / $request->limit);
            
            $result = [
                "users" => $users,
                "totalpages" => $totalPages,
                "page" => $request->page
            ];

            return new UserGetAllResponse($result, "Menampilkan semua data user");

        } catch (\Exception $e) {
        throw $e;
        }
    }
}
