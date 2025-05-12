<?php

namespace App\Service;

use App\Domain\Post;
use App\Repository\PostRepository;
use App\Exception\ValidationException;
use App\Model\Posts\PostGetAllRequest;
use App\Model\Posts\PostGetAllResponse;
use App\Model\Posts\PostGetAllByUserRequest;
use App\Model\Posts\PostGetAllByUserResponse;
use App\Model\Posts\PostGetAllBySearchRequest;
use App\Model\Posts\PostGetAllBySearchResponse;
use App\Model\Posts\PostGetAllByCategoryRequest;
use App\Model\Posts\PostGetAllByCategoryResponse;
use App\Model\Posts\PostGetByIdAndSlugRequest;
use App\Model\Posts\PostGetByIdAndSlugResponse;

class GetPostService
{

    private PostRepository $postRepository;

    public function __construct(PostRepository $postRepository)
    {
        $this->postRepository = $postRepository;
    }
    
    /**
     * @param PostGetAllRequest $request
     * @return PostGetAllResponse
     * @throws ValidationException
     */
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
                throw new ValidationException("Data tidak ditemukan");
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
    
    /**
     * @param PostGetAllByCategoryRequest $request
     * @return PostGetAllByCategoryResponse
     * @throws ValidationException
     */
    public function getAllByCategory(PostGetAllByCategoryRequest $request): PostGetAllByCategoryResponse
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
                throw new ValidationException("Data tidak ditemukan");
            }

            $totalPosts = $this->postRepository->getTotalByCategory($request->category);
            $totalPages = (int) ceil($totalPosts / $request->limit);

            $result = [
                "category" => $request->category,
                "posts" => $posts,
                "totalpages" => $totalPages,
                "page" => $request->page
            ];

            return new PostGetAllByCategoryResponse($result, "Menampilkan semua data post berdasarkan kategori");

        } catch (\Exception $e) {
        throw $e;
        }
    }

    /**
     * @param PostGetAllBySearchRequest $request
     * @return PostGetAllBySearchResponse
     * @throws ValidationException
     */
    public function getAllBySearch(PostGetAllBySearchRequest $request): PostGetAllBySearchResponse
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
                throw new ValidationException("Data tidak ditemukan");
            }

            $totalPosts = $this->postRepository->getTotalBySearch($request->search);
            $totalPages = (int) ceil($totalPosts / $request->limit);

            $result = [
                "search" => $request->search,
                "posts" => $posts,
                "totalpages" => $totalPages,
                "page" => $request->page
            ];

            return new PostGetAllBySearchResponse($result, "Menampilkan semua data post berdasarkan pencarian");

        } catch (\Exception $e) {
        throw $e;
        }
    }

    /**
     * @param PostGetAllByUserRequest $request
     * @return PostGetAllByUserResponse
     * @throws ValidationException
     */
    public function getAllByUser(PostGetAllByUserRequest $request): PostGetAllByUserResponse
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
                throw new ValidationException("Tidak ada postingan");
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

            return new PostGetAllByUserResponse($result, "Menampilkan semua data post berdasarkan user");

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


    /**
     * @param int $postId
     * @return Post|null
     * @throws ValidationException
     */
    public function getById(int $postId): ?Post
    {
        try {
            $post = $this->postRepository->findById($postId);
            if ($post == null) {
                throw new ValidationException("Post tidak ditemukan");
            }
            return $post;
        } catch (\Exception $e) {
            throw $e;
        }
    }
    
    /**
     * @param PostGetByIdAndSlugRequest $request
     * @return PostGetByIdAndSlugResponse
     * @throws ValidationException
     */
    public function getByIdAndSlug(PostGetByIdAndSlugRequest $request): PostGetByIdAndSlugResponse
    {
        try {
            $post = $this->postRepository->findByIdAndSlug(
                $request->postId,
                $request->slug,
                $request->include
            );
            
            if ($post == null || $post["is_published"] == 0) { 
                throw new ValidationException("Post tidak ditemukan"); 
            }
            
            return new PostGetByIdAndSlugResponse($post, "Menampilkan data post berdasarkan id dan slug");
        } catch (\Exception $e) {
            throw $e;
        }
    }
}
