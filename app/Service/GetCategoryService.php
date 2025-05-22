<?php

namespace App\Service;

use App\Exception\NotFoundException;
use App\Repository\CategoryRepository;
use App\Model\Categories\CategoryGetAllResponse;

class GetCategoryService
{

    private CategoryRepository $categoryRepository;

    public function __construct(CategoryRepository $categoryRepository)
    {
        $this->categoryRepository = $categoryRepository;
    }
    
    public function getAll(): CategoryGetAllResponse
    {
        try {
            $categories = $this->categoryRepository->findAll();
            if ($categories == null) {
                return new CategoryGetAllResponse([], "Belum ada kategori");
            }
            return new CategoryGetAllResponse($categories, "Menampilkan semua data kategori", 200);
        } catch (\Exception $e) {
            throw $e;
        }
    }   
}
