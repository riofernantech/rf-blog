<?php

namespace App\Service;

use App\Config\Database;
use App\Helper\ImageHelper;
use App\Exception\ValidationException;
use App\Exception\NotFoundException;
use App\Repository\PostRepository;
use App\Repository\CategoryRepository;
use App\Model\Posts\PostRes;
use App\Model\Posts\PostUpdateReq;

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

    public function execute(PostUpdateReq $request): PostRes
    {
        try {
            Database::beginTransaction();

            $post = $this->postRepository->findByIdAndUserId($request->postId, $request->userId);
            if ($post == null) {
                throw new NotFoundException("Post tidak ditemukan");
            }
            
            $category = $this->categoryRepository->findById($request->categoryId);
            if ($category == null) {
                throw new ValidationException("Category tidak ada");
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
                ImageHelper::deleteImage(["path" => "thumbnail", "name" => $oldThumbnail ]);
            }
            
            return new PostRes($post, "Post berhasil diperbarui", 200);
            
        } catch (\Exception $e) {
            Database::rollbackTransaction();
            throw $e;
        }
    }
}