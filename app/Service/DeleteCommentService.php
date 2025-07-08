<?php

namespace App\Service;

use App\Config\Database;
use App\Exception\DomainException;
use App\Exception\NotFoundException;
use App\Repository\PostRepository;
use App\Repository\UserRepository;
use App\Repository\CommentRepository;
use App\Model\Comments\CommentRes;
use App\Model\Comments\CommentDeleteReq;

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

    public function execute(CommentDeleteReq $request): CommentRes
    {
        try {
            Database::beginTransaction();

            $comment = $this->commentRepository->findById($request->commentId);
            if (!$comment) { throw new NotFoundException('Komentar tidak tersedia'); }  
            
            $user = $this->userRepository->findById($request->userId);
            if (!$user) { throw new NotFoundException('User tidak ditemukan'); }

            $post = $this->postRepository->findById($comment->getPostId());
            if (!$post) { throw new NotFoundException('Post tidak ditemukan'); }

            $isAdmin = $user->getRole() === 'admin';
            $isPostOwner = $post->getUserId() === $request->userId;
            $isCommentOwner = $comment->getUserId() === $request->userId;

            if ($isAdmin || $isPostOwner || $isCommentOwner) {
                $this->commentRepository->deleteById($comment);
            } else {
                throw new DomainException('Anda tidak memiliki akses untuk menghapus komentar ini');
            }

            Database::commitTransaction();
            
            return new CommentRes($comment, "Berhasil menghapus komentar");

          } catch (\Exception $e) {
            Database::rollbackTransaction();
            throw $e;
          }
    }
}
