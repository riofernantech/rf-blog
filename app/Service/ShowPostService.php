<?php

namespace App\Service;

use App\Model\Posts\PostShowReq;
use App\Model\Posts\PostShowRes;
use App\Exception\DomainException;
use App\Repository\PostRepository;
use App\Repository\UserRepository;
use App\Exception\NotFoundException;

class ShowPostService
{

    private PostRepository $postRepository;
    private UserRepository $userRepository;

    public function __construct(PostRepository $postRepository, UserRepository $userRepository)
    {
        $this->postRepository = $postRepository;
        $this->userRepository = $userRepository;
    }
    
    public function execute(PostShowReq $request): PostShowRes
    {
        try {
            $post = $this->postRepository->findByIdAndSlug(
                $request->postId,
                $request->slug
            );
            
            if ($post == null) throw new NotFoundException("Post tidak ditemukan"); 

            $user = $request->user;

            if ($post["is_published"] == 0 && $post["is_draft"] == 1) {
                $this->handlePrivatePost($post, $user);
            }

            if ($post["is_published"] == 0 && $post["is_draft"] == 0) {
                $this->handlePreviewPost($post, $user);
            }
            
            return new PostShowRes($post, "Menampilkan data post berdasarkan id dan slug");
        } catch (\Exception $e) {
            throw $e;
        }
    }

    private function handlePrivatePost($post, $user): void
    {
        if ($user == null || $user->getId() != $post["user_id"]) {
            throw new DomainException("Anda tidak memiliki akses");
        }
    }

    private function handlePreviewPost($post, $user): void
    {
        if ($user == null || ($user->getRole() != 'admin' && $user->getId() != $post["user_id"])) {
            throw new DomainException("Anda tidak memiliki akses");
        }
    }

}
