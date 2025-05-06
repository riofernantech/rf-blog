<?php

namespace App\Service;

use App\Config\Database;
use App\Domain\Category;
use App\Exception\DomainException;
use App\Repository\UserRepository;
use App\Repository\CategoryRepository;
use App\Model\Categories\CategoryCreateResponse;
use App\Model\Categories\CategoryCreateRequest;

class CreateCategoryService
{
    private CategoryRepository $categoryRepository;
    private UserRepository $userRepository;

    public function __construct(CategoryRepository $categoryRepository, UserRepository $userRepository)
    {
        $this->categoryRepository = $categoryRepository;
        $this->userRepository = $userRepository;    
    }

    public function execute(CategoryCreateRequest $request): CategoryCreateResponse
    {
        try {
            Database::beginTransaction();

            $user = $this->userRepository->findById($request->userId);
            if (!$user->isAdmin()) {
                throw new DomainException("Hanya admin yang bisa membuat kategori");
            }

            $category = $this->categoryRepository->findByName($request->name);
            if ($category) {
                throw new DomainException("Kategori sudah ada");
            }

            $category = Category::create(
                $request->name,
                $request->desc
            );
            
            $this->categoryRepository->save($category);
            
            Database::commitTransaction();
            
            return new CategoryCreateResponse($category, "Kategori berhasil dibuat", 201);

          } catch (\Exception $e) {
            Database::rollbackTransaction();
            throw $e;
          }
    }
    
}
