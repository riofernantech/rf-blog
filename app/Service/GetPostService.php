<?php

namespace App\Service;

use App\Domain\Post;
use App\Repository\PostRepository;
use App\Exception\NotFoundException;
use App\Model\Posts\PostGetAllRequest;
use App\Model\Posts\PostGetAllResponse;
use App\Model\Posts\PostGetByUserRequest;
use App\Model\Posts\PostGetByUserResponse;
use App\Model\Posts\PostGetBySearchRequest;
use App\Model\Posts\PostGetBySearchResponse;
use App\Model\Posts\PostGetByCategoryRequest;
use App\Model\Posts\PostGetByCategoryResponse;
use App\Model\Posts\PostGetByIdAndSlugRequest;
use App\Model\Posts\PostGetByIdAndSlugResponse;

class GetPostService
{

    private PostRepository $postRepository;

    public function __construct(PostRepository $postRepository)
    {
        $this->postRepository = $postRepository;
    }
    
    public function getAll(PostGetAllRequest $request): PostGetAllResponse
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

            return new PostGetAllResponse($result, "Menampilkan semua data post");

        } catch (\Exception $e) {
            throw $e;
        }
    }

    public function getByReqPublish(PostGetAllRequest $request): PostGetAllResponse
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

            return new PostGetAllResponse($result, "Menampilkan semua post request publish");

        } catch (\Exception $e) {
            throw $e;
        }
    }
    
    public function getByCategory(PostGetByCategoryRequest $request): PostGetByCategoryResponse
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

            return new PostGetByCategoryResponse($result, "Menampilkan semua data post berdasarkan kategori");

        } catch (\Exception $e) {
        throw $e;
        }
    }

    public function getBySearch(PostGetBySearchRequest $request): PostGetBySearchResponse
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

            return new PostGetBySearchResponse($result, "Menampilkan semua data post berdasarkan pencarian");

        } catch (\Exception $e) {
            throw $e;
        }
    }

    public function getByUser(PostGetByUserRequest $request): PostGetByUserResponse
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

            return new PostGetByUserResponse($result, "Menampilkan semua data post berdasarkan user");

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
    
    public function getByIdAndSlug(PostGetByIdAndSlugRequest $request): PostGetByIdAndSlugResponse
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
            
            return new PostGetByIdAndSlugResponse($post, "Menampilkan data post berdasarkan id dan slug");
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
