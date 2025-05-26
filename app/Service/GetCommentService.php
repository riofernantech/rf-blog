<?php

namespace App\Service;

use App\Exception\NotFoundException;
use App\Repository\CommentRepository;
use App\Model\Comments\CommentGetAllRequest;
use App\Model\Comments\CommentGetAllResponse;
use App\Model\Comments\CommentGetByPostResponse;
use App\Model\Comments\CommentGetByUserPostsRequest;
use App\Model\Comments\CommentGetByUserPostsResponse;

class GetCommentService
{
    private CommentRepository $commentRepository;

    public function __construct(CommentRepository $commentRepository)
    {
        $this->commentRepository = $commentRepository;
    }
    
    public function getAll(CommentGetAllRequest $request): CommentGetAllResponse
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

            return new CommentGetAllResponse($result, "Menampilkan semua data komentar");
        } catch (\Exception $e) {
            throw $e;
        }
    }

    public function getByUserPosts(CommentGetByUserPostsRequest $request): CommentGetByUserPostsResponse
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

            return new CommentGetByUserPostsResponse($result, "Menampilkan semua data komentar dari post user"); 
          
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

    public function getByPost(int $postId): CommentGetByPostResponse
    {
        try {
            $comments = $this->commentRepository->findByPostId($postId);
            if ($comments == null) {
                return new CommentGetByPostResponse([], "Belum ada komentar pada post ini");
            }
            return new CommentGetByPostResponse($comments, "Menampilkan semua data komentar dari post");
        } catch (\Exception $e) {
            throw $e;
        }
    }

    public function getTotalByUserPosts(int $userId): int
    {
        return $this->commentRepository->getTotalByUserPosts($userId);
    }
}
