<?php

namespace App\Service;

use App\Config\Database;
use App\Helper\ImageHelper;
use App\Exception\NotFoundException;
use App\Repository\PostRepository;
use App\Repository\CommentRepository;
use App\Model\Posts\PostRes;
use App\Model\Posts\PostDeleteReq;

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

    public function execute(PostDeleteReq $request): PostRes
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
            
            return new PostRes($post, "Post berhasil dihapus", 200);
        } catch (\Exception $e) {
            Database::rollbackTransaction();
            throw $e;
        }
        
    }
}