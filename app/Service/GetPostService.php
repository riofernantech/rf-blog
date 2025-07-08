<?php

namespace App\Service;

use App\Domain\Post;
use App\Exception\NotFoundException;
use App\Repository\PostRepository;
use App\Model\Posts\PostGetAllReq;
use App\Model\Posts\PostGetByUserReq;
use App\Model\Posts\PostGetBySearchReq;
use App\Model\Posts\PostGetByCategoryReq;
use App\Model\Posts\PostGetByIdAndSlugReq;
use App\Model\Posts\PostGetByIdAndSlugRes;
use App\Model\Posts\PostPaginationRes;

class GetPostService
{

    private PostRepository $postRepository;

    public function __construct(PostRepository $postRepository)
    {
        $this->postRepository = $postRepository;
    }
    
    public function getAll(PostGetAllReq $request): PostPaginationRes
    {
        $request->order = self::handleOrderBy($request->order);

        try {
            $posts = $this->postRepository->findAllPaginated(
                $request->limit, 
                $request->getOffset(), 
                $request->order
            );

            if ($posts == null) {
                throw new NotFoundException("Data tidak ditemukan");
            }

            $totalPosts = $this->postRepository->getTotal();
            $totalPages = (int) ceil($totalPosts / $request->limit);
            
            $result = [
                "posts" => $posts,
                "totalpages" => $totalPages,
                "page" => $request->page
            ];

            return new PostPaginationRes($result, "Menampilkan semua data post");

        } catch (\Exception $e) {
            throw $e;
        }
    }

    public function getByReqPublish(PostGetAllReq $request): PostPaginationRes
    {
        $request->order = self::handleOrderBy($request->order);

        try {
            $posts = $this->postRepository->findByReqPublishPaginated(
                $request->limit, 
                $request->getOffset(), 
                $request->order
            );

            if ($posts == null) {
                throw new NotFoundException("Data tidak ditemukan");
            }

            $totalPosts = $this->postRepository->getTotalByReqPublish();
            $totalPages = (int) ceil($totalPosts / $request->limit);
            
            $result = [
                "posts" => $posts,
                "totalpages" => $totalPages,
                "page" => $request->page
            ];

            return new PostPaginationRes($result, "Menampilkan semua post request publish");

        } catch (\Exception $e) {
            throw $e;
        }
    }
    
    public function getByCategory(PostGetByCategoryReq $request): PostPaginationRes
    {
        $request->order = self::handleOrderBy($request->order);

        try {
            $posts = $this->postRepository->findByCategoryPaginated(
                $request->limit,
                $request->getOffset(),
                $request->category,
                $request->order
            );

            if ($posts == null) {
                throw new NotFoundException("Data tidak ditemukan");
            }

            $totalPosts = $this->postRepository->getTotalByCategory($request->category);
            $totalPages = (int) ceil($totalPosts / $request->limit);

            $result = [
                "category" => $request->category,
                "posts" => $posts,
                "totalpages" => $totalPages,
                "page" => $request->page
            ];

            return new PostPaginationRes($result, "Menampilkan semua data post berdasarkan kategori");

        } catch (\Exception $e) {
        throw $e;
        }
    }

    public function getBySearch(PostGetBySearchReq $request): PostPaginationRes
    {
        $request->order = self::handleOrderBy($request->order);
        
        try {
            $posts = $this->postRepository->findBySearchPaginated(
                $request->limit, 
                $request->getOffset(), 
                $request->search, 
                $request->order
            );

            if ($posts == null) {
                throw new NotFoundException("Data tidak ditemukan");
            }

            $totalPosts = $this->postRepository->getTotalBySearch($request->search);
            $totalPages = (int) ceil($totalPosts / $request->limit);

            $result = [
                "search" => $request->search,
                "posts" => $posts,
                "totalpages" => $totalPages,
                "page" => $request->page
            ];

            return new PostPaginationRes($result, "Menampilkan semua data post berdasarkan pencarian");

        } catch (\Exception $e) {
            throw $e;
        }
    }

    public function getByUser(PostGetByUserReq $request): PostPaginationRes
    {
        $request->order = self::handleOrderBy($request->order);

        try {
            $posts = $this->postRepository->findByUserPaginated(
                $request->limit, 
                $request->getOffset(), 
                $request->userId, 
                $request->isDraft, 
                $request->isPublished, 
                $request->order
            );

            if ($posts == null) {
                throw new NotFoundException("Tidak ada postingan");
            }

            $totalPosts = $this->postRepository->getTotalByUser(
                $request->userId, 
                $request->isDraft, 
                $request->isPublished
            );
            
            $totalPages = (int) ceil($totalPosts / $request->limit);

            $result = [
                "user_id" => $request->userId,
                "posts" => $posts,
                "totalpages" => $totalPages,
                "page" => $request->page
            ];

            return new PostPaginationRes($result, "Menampilkan semua data post berdasarkan user");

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

    public function getById(int $postId): ?Post
    {
        try {
            $post = $this->postRepository->findById($postId);
            if ($post == null) {
                throw new NotFoundException("Post tidak ditemukan");
            }
            return $post;
        } catch (\Exception $e) {
            throw $e;
        }
    }
    
    public function getByIdAndSlug(PostGetByIdAndSlugReq $request): PostGetByIdAndSlugRes
    {
        try {
            $post = $this->postRepository->findByIdAndSlug(
                $request->postId,
                $request->slug,
                $request->include
            );
            
            if ($post == null || $post["is_published"] == 0) { 
                throw new NotFoundException("Post tidak ditemukan"); 
            }
            
            return new PostGetByIdAndSlugRes($post, "Menampilkan data post berdasarkan id dan slug");
        } catch (\Exception $e) {
            throw $e;
        }
    }

    public function getTotal(): int
    {
        return $this->postRepository->getTotal();
    }

    public function getTotalByUser(int $userId, int $isDraft = 0, int $isPublished = 1): int
    {
        return $this->postRepository->getTotalByUser($userId, $isDraft, $isPublished);
    }
}
