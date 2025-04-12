<?php

namespace App\Service;

use App\Helper\ImageHelper;
use App\Config\Database;
use App\Exception\NotFoundException;
use App\Repository\PostRepository;
use App\Repository\CategoryRepository;
use App\Model\Posts\PostUpdateRequest;
use App\Model\Posts\PostUpdateResponse;
use App\Exception\ValidationException;

class UpdatePostService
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

    public function execute(PostUpdateRequest $request): PostUpdateResponse
    {
        try {
            Database::beginTransaction();

            $category = $this->categoryRepository->findById($request->categoryId);
            if ($category == null) {
                throw new ValidationException("Category tidak ada");
            }
            
            $post = $this->postRepository->findByIdAndUserId($request->postId, $request->userId);
            if ($post == null) {
                throw new NotFoundException("Post tidak ditemukan");
            }

            $thumbnail = $post->getThumbnail();
            $oldThumbnail = null;

            if ($request->thumbnail) {
                $thumbnail = ImageHelper::generateImageName($request->thumbnail, "thumbnail");
                $oldThumbnail = $post->getThumbnail();
            }

            $post->updatePost(
                $request->categoryId,
                $request->title,
                $request->body,
                $thumbnail,
                $request->tags ?? []
            );
            
            $this->postRepository->update($post);

            Database::commitTransaction();

            if ($request->thumbnail) {
                ImageHelper::uploadImage($request->thumbnail, 'thumbnail', $thumbnail);
            }

            if ($oldThumbnail) {
                ImageHelper::deleteImage(["path" => "thumbnail", "name" => $oldThumbnail ]);
            }
            
            return new PostUpdateResponse($post);
            
        } catch (\Exception $e) {
            Database::rollbackTransaction();
            throw $e;
        }
    }
}