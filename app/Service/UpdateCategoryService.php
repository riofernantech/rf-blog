<?php

namespace App\Service;

use App\Config\Database;
use App\Domain\Category;
use App\Exception\DomainException;
use App\Exception\NotFoundException;
use App\Repository\UserRepository;
use App\Repository\CategoryRepository;
use App\Model\Categories\CategoryUpdateRequest;
use App\Model\Categories\CategoryUpdateResponse;

class UpdateCategoryService
{
    private CategoryRepository $categoryRepository;
    private UserRepository $userRepository;

    public function __construct(CategoryRepository $categoryRepository, UserRepository $userRepository)
    {
        $this->categoryRepository = $categoryRepository;
        $this->userRepository = $userRepository;    
    }

    public function execute(CategoryUpdateRequest $request): CategoryUpdateResponse
    {
        try {
            Database::beginTransaction();

            $user = $this->userRepository->findById($request->userId);
            if (!$user->isAdmin()) {
                throw new DomainException("Hanya admin yang dapat mengubah kategori");
            }

            $category = $this->categoryRepository->findById($request->categoryId);
            if ($category == null) {
                throw new NotFoundException("Kategori tidak ditemukan");
            }

            if ($request->name == $category->getName()) {
                throw new DomainException("Tidak ada yang diubah");
            }

            $category = Category::create(
                $request->name, 
                $request->desc
            );

            $this->categoryRepository->update($category);
            
            Database::commitTransaction();
            
            return new CategoryUpdateResponse($category, "Kategori berhasil diubah", 200);

          } catch (\Exception $e) {
            Database::rollbackTransaction();
            throw $e;
          }
    }
    
}
