<?php

namespace App\Service;

use App\Config\Database;
use App\Exception\NotFoundException;
use App\Repository\PostRepository;
use App\Model\Posts\PostRes;
use App\Model\Posts\PostUnReqPublishReq;

class UnReqPublishPostService
{
    private PostRepository $postRepository;

    public function __construct( 
        PostRepository $postRepository
    )
    {
        $this->postRepository = $postRepository;
    }

    public function execute(PostUnReqPublishReq $request): PostRes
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
            
            return new PostRes($post, "Post dipindah ke draft", 200);
            
        } catch (\Exception $e) {
            Database::rollbackTransaction();
            throw $e;
        }
    }

}