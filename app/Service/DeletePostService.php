<?php

namespace App\Service;

use App\Config\Database;
use App\Exception\NotFoundException;
use App\Helper\ImageHelper;
use App\Repository\PostRepository;
use App\Model\Posts\PostDeleteRequest;
use App\Model\Posts\PostDeleteResponse;
use App\Repository\CommentRepository;

class DeletePostService
{
    private PostRepository $postRepository;
    private CommentRepository $commentRepository;

    public function __construct( 
        PostRepository $postRepository,
        CommentRepository $commentRepository
    )
    {
        $this->postRepository = $postRepository;
        $this->commentRepository = $commentRepository;
    }

    public function execute(PostDeleteRequest $request): PostDeleteResponse
    {
        try {
            Database::beginTransaction();
            
            $post = $this->postRepository->findByIdAndUserId($request->postId, $request->userId);
            if ($post == null) {
                throw new NotFoundException("Post tidak ditemukan");
            }

            $post->isAllowDelete();
            
            $this->commentRepository->deleteByPostId($post->getId());
            $this->postRepository->deleteByIdAndUserId($post);

            Database::commitTransaction();
            
            ImageHelper::deleteImage([ "path" => "thumbnail", "name" => $post->getThumbnail() ]);
            
            return new PostDeleteResponse($post, "Post berhasil dihapus", 200);
        } catch (\Exception $e) {
            Database::rollbackTransaction();
            throw $e;
        }
        
    }
}