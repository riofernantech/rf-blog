<?php

namespace App\Service;

use App\Repository\CategoryRepository;
use App\Model\Categories\CategoryGetAllRes;

class GetCategoryService
{

    private CategoryRepository $categoryRepository;

    public function __construct(CategoryRepository $categoryRepository)
    {
        $this->categoryRepository = $categoryRepository;
    }
    
    public function getAll(): CategoryGetAllRes
    {
        try {
            $categories = $this->categoryRepository->findAll();
            if ($categories == null) {
                return new CategoryGetAllRes([], "Belum ada kategori");
            }
            return new CategoryGetAllRes($categories, "Menampilkan semua data kategori", 200);
        } catch (\Exception $e) {
            throw $e;
        }
    }   
}
