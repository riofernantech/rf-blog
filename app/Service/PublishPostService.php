<?php

namespace App\Service;

use App\Config\Database;
use App\Exception\NotFoundException;
use App\Exception\ValidationException;
use App\Repository\PostRepository;
use App\Model\Posts\PostPublishRequest;
use App\Model\Posts\PostPublishResponse;
use App\Repository\UserRepository;

class PublishPostService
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

    public function execute(PostPublishRequest $request): PostPublishResponse
    {
        try {
            Database::beginTransaction();

            $post = $this->postRepository->findByIdAndUserId($request->postId, $request->userId);
            if ($post == null) {
                throw new NotFoundException("Post tidak ditemukan");
            }

            $user = $this->userRepository->findById($request->userId);

            $responseMessage = match ($request->publication) {
                "publish" => $this->handlePublish($post, $user),
                "unpublish" => $this->handleUnpublish($post),
                default => throw new ValidationException("Parameter tidak valid")
            };
            
            $this->postRepository->updatePublish($post);

            Database::commitTransaction();
            
            return new PostPublishResponse($post, $responseMessage, 200);
            
        } catch (\Exception $e) {
            Database::rollbackTransaction();
            throw $e;
        }
    }

    private function handlePublish($post, $user): string
    {
        if ($post->isApproved() === "approved") {
            $post->publish();
            return "Post berhasil dipublikasikan";
        }

        if ($user->isAdmin()) {
            $post->requestPublish();
            $post->approve();
            $post->publish();
            return "Post berhasil dipublikasikan";
        }

        $post->requestPublish();
        return "Post berhasil diajukan untuk publikasi";
    }

    private function handleUnpublish($post): string
    {
        $post->unpublish();
        return "Unpublish post berhasil";
    }
}