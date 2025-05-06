<?php

namespace App\Service;

use App\Domain\Comment;
use App\Config\Database;
use App\Exception\NotFoundException;
use App\Repository\PostRepository;
use App\Repository\CommentRepository;
use App\Model\Comments\CommentCreateRequest;
use App\Model\Comments\CommentCreateResponse;
use App\Exception\DomainException;

class CreateCommentService
{
    private CommentRepository $commentRepository;
    private PostRepository $postRepository;

    public function __construct(CommentRepository $commentRepository, PostRepository $postRepository)
    {
        $this->commentRepository = $commentRepository;
        $this->postRepository = $postRepository;
    }

    public function execute(CommentCreateRequest $request): CommentCreateResponse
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
            
            return new CommentCreateResponse($comment, "Komentar berhasil dibuat", 201);

          } catch (\Exception $e) {
            Database::rollbackTransaction();
            throw $e;
          }
    }
}
