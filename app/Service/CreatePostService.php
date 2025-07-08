<?php

namespace App\Service;

use App\Domain\Post;
use App\Config\Database;
use App\Helper\ImageHelper;
use App\Exception\ValidationException;
use App\Repository\PostRepository;
use App\Repository\CategoryRepository;
use App\Model\Posts\PostRes;
use App\Model\Posts\PostCreateReq;

class CreatePostService
{
    private PostRepository $postRepository;
    private CategoryRepository $categoryRepository;

    public function __construct( 
        PostRepository $postRepository,
        CategoryRepository $categoryRepository
    )
    {
        $this->postRepository = $postRepository;
        $this->categoryRepository = $categoryRepository;
    }

    public function execute(PostCreateReq $request): PostRes
    {    
        try {
            Database::beginTransaction();

            $category = $this->categoryRepository->findById($request->categoryId);
            if ($category == null) {
                throw new ValidationException("Category tidak ada");
            }

            $thumbnail = "default.png";

            if ($request->thumbnail) {
                $thumbnail = ImageHelper::generateImageName($request->thumbnail);
            }

            $post = Post::createPost(
                $request->userId,
                $request->categoryId,
                $request->title,
                $request->body,
                $thumbnail,
                $request->tags ?? []
            );
            
            $post = $this->postRepository->save($post);

            $post = $this->postRepository->findBySlug($post->getSlug());
            
            Database::commitTransaction();

            if ($request->thumbnail) {
                ImageHelper::uploadImage($request->thumbnail, 'thumbnail', $thumbnail);
            }
            
            return new PostRes($post, "Post berhasil dibuat", 201);

        } catch (\Exception $e) {
            Database::rollbackTransaction();
            throw $e;
        }
    }
}