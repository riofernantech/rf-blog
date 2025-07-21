<?php

namespace App\Service;

use App\Exception\NotFoundException;
use App\Repository\CommentRepository;
use App\Model\Comments\CommentGetAllReq;
use App\Model\Comments\CommentGetByPostRes;
use App\Model\Comments\CommentPaginationRes;
use App\Model\Comments\CommentGetByUserPostsReq;

class GetCommentService
{
    private CommentRepository $commentRepository;

    public function __construct(CommentRepository $commentRepository)
    {
        $this->commentRepository = $commentRepository;
    }
    
    public function getAll(CommentGetAllReq $request): CommentPaginationRes
    {
        self::handleOrderBy($request->order);

        try {
            $comments = $this->commentRepository->findAllPaginated(
                $request->limit, 
                $request->getOffset(), 
                $request->order
            );

            if ($comments == null) {
                throw new NotFoundException("Data tidak ditemukan");
            }

            $totalComments = $this->commentRepository->getTotal();
            $totalPages = (int) ceil($totalComments / $request->limit);
            
            $result = [
                "comments" => $comments,
                "totalpages" => $totalPages,
                "page" => $request->page
            ];

            return new CommentPaginationRes($result, "Menampilkan semua data komentar");
        } catch (\Exception $e) {
            throw $e;
        }
    }

    public function getByUserPosts(CommentGetByUserPostsReq $request): CommentPaginationRes
    {
        self::handleOrderBy($request->order);

        try {
            $comments = $this->commentRepository->findByUserPosts(
                $request->limit, 
                $request->getOffset(), 
                $request->userId,
                $request->order
            );

            if ($comments == null) {
                throw new NotFoundException("Data tidak ditemukan");
            }
            $totalComments = $this->commentRepository->getTotalByUserPosts($request->userId);
            $totalPages = (int) ceil($totalComments / $request->limit);

            $result = [
                "comments" => $comments,
                "totalpages" => $totalPages,
                "page" => $request->page
            ];

            return new CommentPaginationRes($result, "Menampilkan semua data komentar dari post user"); 
          
        } catch (\Exception $e) {
            throw $e;
        }
    }

    private function handleOrderBy(string $request) : string
    {
        $request = strtoupper($request);
        if (!in_array($request, ['ASC', 'DESC'])) {
            $request = 'DESC';
        }
        return $request;
    }

    public function getByPost(int $postId): CommentGetByPostRes
    {
        try {
            $comments = $this->commentRepository->findByPostId($postId);
            if ($comments == null) {
                return new CommentGetByPostRes([], "Belum ada komentar pada post ini");
            }
            return new CommentGetByPostRes($comments, "Menampilkan semua data komentar dari post");
        } catch (\Exception $e) {
            throw $e;
        }
    }

    public function getTotal(): int
    {
        return $this->commentRepository->getTotal();
    }

    public function getTotalByUserPosts(int $userId): int
    {
        return $this->commentRepository->getTotalByUserPosts($userId);
    }
}
