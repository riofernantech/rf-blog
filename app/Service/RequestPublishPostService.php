<?php

namespace App\Service;

use App\Config\Database;
use App\Exception\NotFoundException;
use App\Repository\PostRepository;
use App\Model\Posts\PostReqPublishRequest;
use App\Model\Posts\PostReqPublishResponse;
use App\Repository\UserRepository;

class RequestPublishPostService
{
    private PostRepository $postRepository;
    private UserRepository $userRepository;

    public function __construct( 
        PostRepository $postRepository,
        UserRepository $userRepository
    )
    {
        $this->postRepository = $postRepository;
        $this->userRepository = $userRepository;
    }

    public function execute(PostReqPublishRequest $request): PostReqPublishResponse
    {
        try {
            Database::beginTransaction();

            $post = $this->postRepository->findByIdAndUserId($request->postId, $request->userId);
            if ($post == null) {
                throw new NotFoundException("Post tidak ditemukan");
            }

            $user = $this->userRepository->findById($request->userId);
            
            if ($user->getRole() === "admin") {
                $post->requestPublish();
                $post->approve();
            } else {
                $post->requestPublish();
            }

            
            $this->postRepository->update($post);

            Database::commitTransaction();

            
            return new PostReqPublishResponse($post, "Request publish berhasil", 200);
            
        } catch (\Exception $e) {
            Database::rollbackTransaction();
            throw $e;
        }
    }
}