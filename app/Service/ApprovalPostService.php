<?php

namespace App\Service;

use DomainException;
use App\Config\Database;
use App\Repository\PostRepository;
use App\Repository\UserRepository;
use App\Exception\NotFoundException;
use App\Model\Posts\PostApprovalRequest;
use App\Model\Posts\PostReqPublishResponse;
use App\Repository\PostMessageRepository;

class ApprovalPostService
{
    private PostRepository $postRepository;
    private UserRepository $userRepository;
    private PostMessageRepository $postMessageRepository;

    public function __construct( 
        PostRepository $postRepository,
        UserRepository $userRepository
    )
    {
        $this->postRepository = $postRepository;
        $this->userRepository = $userRepository;
    }

    public function execute(PostApprovalRequest $request): PostReqPublishResponse
    {
        try {
            Database::beginTransaction();

            $post = $this->postRepository->findByIdAndUserId($request->postId, $request->userId);
            if ($post == null) {
                throw new NotFoundException("Post tidak ditemukan");
            }

            $user = $this->userRepository->findById($request->userId);

            if ($user->getRole() === "member") {
                throw new DomainException("Hanya admin yang dapat akses");
            }

            if ($request->approval === "approve") {
                $post->approve();
            } else {
                $post->reject();
            }

            
            $this->postRepository->update($post);

            Database::commitTransaction();

            
            return new PostReqPublishResponse($post);
            
        } catch (\Exception $e) {
            Database::rollbackTransaction();
            throw $e;
        }
    }
}