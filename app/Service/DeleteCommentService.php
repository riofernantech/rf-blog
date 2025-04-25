<?php

namespace App\Service;

use App\Config\Database;
use App\Repository\PostRepository;
use App\Repository\CommentRepository;
use App\Repository\UserRepository;
use App\Model\Comments\CommentDeleteRequest;
use App\Model\Comments\CommentDeleteResponse;
use App\Exception\NotFoundException;
use App\Exception\DomainException;

class DeleteCommentService
{
    private CommentRepository $commentRepository;
    private PostRepository $postRepository;
    private UserRepository $userRepository;

    public function __construct(
        CommentRepository $commentRepository, 
        PostRepository $postRepository,
        UserRepository $userRepository)
    {
        $this->commentRepository = $commentRepository;
        $this->postRepository = $postRepository;
        $this->userRepository = $userRepository;
    }

    public function execute(CommentDeleteRequest $request): CommentDeleteResponse
    {
        try {
            Database::beginTransaction();

            $comment = $this->commentRepository->findById($request->commentId);
            if (!$comment) { throw new NotFoundException('Komentar tidak tersedia'); }  
            
            $user = $this->userRepository->findById($request->userId);
            if (!$user) { throw new NotFoundException('User tidak ditemukan'); }

            $post = $this->postRepository->findById($comment->getPostId());
            if (!$post) { throw new NotFoundException('Post tidak ditemukan'); }

            if ($user->getRole() === 'admin') {
                $this->commentRepository->deleteById($comment);
            } else {
                if ($post->getUserId() === $request->userId || $comment->getUserId() === $request->userId) {
                    $this->commentRepository->deleteById($comment);
                } else {
                    throw new DomainException('Anda tidak memiliki akses untuk menghapus komentar ini');
                }
            }

            Database::commitTransaction();
            
            return new CommentDeleteResponse($comment, "Berhasil menghapus komentar");

          } catch (\Exception $e) {
            Database::rollbackTransaction();
            throw $e;
          }
    }
}
