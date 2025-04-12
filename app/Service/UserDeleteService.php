<?php

namespace App\Service;

use App\Helper\Logger;
use App\Helper\ImageHelper;
use App\Config\Database;
use App\Exception\NotFoundException;
use App\Repository\PostRepository;
use App\Repository\UserRepository;
use App\Repository\CommentRepository;
use App\Model\Users\UserDeleteRequest;
use App\Model\Users\UserDeleteResponse;

class UserDeleteService
{
    private UserRepository $userRepository;
    private PostRepository $postRepository;
    private CommentRepository $commentRepository;

    public function __construct( 
        UserRepository $userRepository,
        PostRepository $postRepository,
        CommentRepository $commentRepository
    )
    {
        $this->userRepository = $userRepository;
        $this->postRepository = $postRepository;
        $this->commentRepository = $commentRepository;
    }

    public function execute(UserDeleteRequest $request): UserDeleteResponse
    {
        $user = $this->userRepository->findById($request->userId);
    
        if ($user == null) {
           throw new NotFoundException("User Tidak Ada");
        }
    
        try {
          Database::beginTransaction();
    
          $this->commentRepository->deleteByUserPosts($user->getId());
          $this->commentRepository->deleteByUserId($user->getId());
    
          $posts = $this->postRepository->findByUserId($user->getId());
    
          $this->postRepository->deleteByUserId($user->getId());
    
          $user = $this->userRepository->delete($user);

          Database::commitTransaction();

          if ($posts) {
            foreach ($posts as $post) {
              ImageHelper::deleteImage([ "path" => "thumbnail", "name" => $post->thumbnail ]);
            }
          }

          ImageHelper::deleteImage([ "path" => "avatar", "name" => $user->getAvatar() ]);
    
          //  notification
          
          Logger::log()->warning('User deleted', ['username' => $user->getName()]);

          return new UserDeleteResponse($user);
        } catch (\Exception $e) {
          Database::rollbackTransaction();
          throw $e;
        }
      }
}