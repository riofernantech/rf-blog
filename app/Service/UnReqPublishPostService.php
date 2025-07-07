<?php

namespace App\Service;

use App\Config\Database;
use App\Exception\NotFoundException;
use App\Repository\PostRepository;
use App\Model\Posts\PostPublishResponse;
use App\Model\Posts\PostResponse;
use App\Model\Posts\PostUnReqPublishRequest;

class UnReqPublishPostService
{
    private PostRepository $postRepository;

    public function __construct( 
        PostRepository $postRepository
    )
    {
        $this->postRepository = $postRepository;
    }

    public function execute(PostUnReqPublishRequest $request): PostResponse
    {
        try {
            Database::beginTransaction();

            $post = $this->postRepository->findByIdAndUserId($request->postId, $request->userId);
            if ($post == null) {
                throw new NotFoundException("Post tidak ditemukan");
            }

            $post->unRequestPublish();
            
            $this->postRepository->updatePublish($post);

            Database::commitTransaction();
            
            return new PostResponse($post, "Post dipindah ke draft", 200);
            
        } catch (\Exception $e) {
            Database::rollbackTransaction();
            throw $e;
        }
    }

}