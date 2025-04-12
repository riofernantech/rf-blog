<?php

namespace App\Service;

use App\Domain\Post;
use App\Helper\Helper;
use App\Config\Database;
use App\Helper\ImageHelper;
use App\Repository\PostRepository;
use App\Exception\ValidationException;
use App\Model\Posts\PostCreateRequest;
use App\Repository\CategoryRepository;
use App\Model\Posts\PostCreateResponse;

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

    public function execute(PostCreateRequest $request): PostCreateResponse
    {    
        try {
            Database::beginTransaction();

            $category = $this->categoryRepository->findById($request->categoryId);
            if ($category == null) {
                throw new ValidationException("Category tidak ada");
            }

            $thumbnail = "default.png";

            if ($request->thumbnail) {
                $thumbnail = ImageHelper::generateImageName($request->thumbnail, "thumbnail");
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
            
            return new PostCreateResponse($post);

        } catch (\Exception $e) {
            Database::rollbackTransaction();
            throw $e;
        }
    }
}