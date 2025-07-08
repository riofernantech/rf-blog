<?php

namespace App\Service;

use App\Domain\Comment;
use App\Config\Database;
use App\Exception\DomainException;
use App\Exception\NotFoundException;
use App\Repository\CommentRepository;
use App\Repository\PostRepository;
use App\Model\Comments\CommentRes;
use App\Model\Comments\CommentCreateReq;

class CreateCommentService
{
    private CommentRepository $commentRepository;
    private PostRepository $postRepository;

    public function __construct(CommentRepository $commentRepository, PostRepository $postRepository)
    {
        $this->commentRepository = $commentRepository;
        $this->postRepository = $postRepository;
    }

    public function execute(CommentCreateReq $request): CommentRes
    {
        $post = $this->postRepository->findById($request->postId);
        if (!$post) {
            throw new NotFoundException('Post tidak tersedia');
        } else if (!$post->isPublished()) {
            throw new DomainException('Tidak bisa komentar di post yang tidak dipublikasikan');
        }  

        try {
            Database::beginTransaction();

            $comment = Comment::create(
                $request->body,
                $request->postId,
                $request->userId
            );
            
            $this->commentRepository->save($comment);
            
            Database::commitTransaction();
            
            return new CommentRes($comment, "Komentar berhasil dibuat", 201);

          } catch (\Exception $e) {
            Database::rollbackTransaction();
            throw $e;
          }
    }
}
