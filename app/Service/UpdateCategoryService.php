<?php

namespace App\Service;

use App\Config\Database;
use App\Exception\DomainException;
use App\Exception\NotFoundException;
use App\Repository\UserRepository;
use App\Repository\CategoryRepository;
use App\Model\Categories\CategoryRes;
use App\Model\Categories\CategoryUpdateReq;

class UpdateCategoryService
{
    private CategoryRepository $categoryRepository;
    private UserRepository $userRepository;

    public function __construct(CategoryRepository $categoryRepository, UserRepository $userRepository)
    {
        $this->categoryRepository = $categoryRepository;
        $this->userRepository = $userRepository;    
    }

    public function execute(CategoryUpdateReq $request): CategoryRes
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

            if ($request->name == $category->getName() && $request->desc == $category->getDesc()) {
                throw new DomainException("Tidak ada yang diubah");
            }

            $category->update( $request->name, $request->desc );

            $this->categoryRepository->update($category);
            
            Database::commitTransaction();
            
            return new CategoryRes($category, "Kategori berhasil diubah", 200);

          } catch (\Exception $e) {
            Database::rollbackTransaction();
            throw $e;
          }
    }
    
}
