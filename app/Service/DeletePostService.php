<?php

namespace App\Service;

use App\Config\Database;
use App\Helper\ImageHelper;
use App\Exception\NotFoundException;
use App\Repository\PostRepository;
use App\Repository\CommentRepository;
use App\Model\Posts\PostRes;
use App\Model\Posts\PostDeleteReq;
use App\Repository\UserRepository;
use App\Exception\DomainException;
use App\Repository\PostMessageRepository;

class DeletePostService
{
    private PostRepository $postRepository;
    private CommentRepository $commentRepository;
    private UserRepository $userRepository;
    private PostMessageRepository $postMessageRepository;

    public function __construct( 
        PostRepository $postRepository,
        CommentRepository $commentRepository,
        UserRepository $userRepository,
        PostMessageRepository $postMessageRepository
    )
    {
        $this->postRepository = $postRepository;
        $this->commentRepository = $commentRepository;
        $this->userRepository = $userRepository;
        $this->postMessageRepository = $postMessageRepository;
    }

    public function execute(PostDeleteReq $request): PostRes
    {
        try {
            Database::beginTransaction();
            
            $post = $this->postRepository->findById($request->postId);
            if ($post == null) {
                throw new NotFoundException("Post tidak ditemukan");
            }

            $user = $this->userRepository->findById($request->userId);

            $this->checkAllow($post, $user);

            $this->postMessageRepository->deleteByPostId($post->getId());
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

    private function checkAllow($post, $user){
        if ($user->getRole() == "member") {
                if ($post->getUserId() !== $user->getId()) {
                    throw new DomainException("Kamu tidak memiliki akses");
                } else if($post->getUserId() == $user->getId()){
                    $post->isAllowDelete();
                }
            }
    }
}