<?php

namespace App\Service;

use App\Config\Database;
use App\Domain\Category;
use App\Exception\DomainException;
use App\Repository\UserRepository;
use App\Repository\CategoryRepository;
use App\Model\Categories\CategoryRes;
use App\Model\Categories\CategoryCreateReq;

class CreateCategoryService
{
    private CategoryRepository $categoryRepository;
    private UserRepository $userRepository;

    public function __construct(CategoryRepository $categoryRepository, UserRepository $userRepository)
    {
        $this->categoryRepository = $categoryRepository;
        $this->userRepository = $userRepository;    
    }

    public function execute(CategoryCreateReq $request): CategoryRes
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
            
            return new CategoryRes($category, "Kategori berhasil dibuat", 201);

          } catch (\Exception $e) {
            Database::rollbackTransaction();
            throw $e;
          }
    }
    
}
