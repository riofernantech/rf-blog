<?php

namespace App\Service;

use App\Config\Database;
use App\Repository\CategoryRepository;
use App\Exception\ValidationException;

class CategoryService
{
  private CategoryRepository $categoryRepository;

  public function __construct(CategoryRepository $categoryRepository)
  {
    $this->categoryRepository = $categoryRepository;
  }
  
  public function showAll(): array
  {
    try {
      $categories = $this->categoryRepository->findAll();
      if ($categories == null) {
        return [];
      }
      return $categories;
    } catch (\Exception $e) {
      throw $e;
    }
  }
  
}