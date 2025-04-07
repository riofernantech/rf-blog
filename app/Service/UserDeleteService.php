<?php

namespace App\Service;

use App\Helper\Helper;
use App\Helper\Logger;
use App\Config\Database;
use App\Repository\PostRepository;
use App\Repository\UserRepository;
use App\Repository\CommentRepository;
use App\Exception\ValidationException;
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

    public function deleteUserAndData(UserDeleteRequest $request): UserDeleteResponse
    {
        $user = $this->userRepository->findById($request->userId);
    
        if ($user == null) {
           throw new ValidationException("User Tidak Ada");
        }
    
        try {
          Database::beginTransaction();
    
          $comments = $this->commentRepository->deleteByUserPosts($user->getId());
          
          $comments = $this->commentRepository->deleteByUserId($user->getId());
    
          $posts = $this->postRepository->findByUserId($user->getId());
          if ($posts) {
            foreach ($posts as $post) {
              Helper::deleteImage([
                "path" => "thumbnail",
                "name" => $post->thumbnail
              ]);
            }
          }
    
          $this->postRepository->deleteByUserId($user->getId());
    
          $user = $this->userRepository->delete($user);
          Helper::deleteImage([
            "path" => "avatar",
            "name" => $user->getAvatar()
          ]);
    
          //  notification
          
          Logger::log()->warning('User deleted', ['username' => $user->getName()]);
    
          Database::commitTransaction();
          $response = new UserDeleteResponse($user);
          return $response;
        } catch (\Exception $e) {
          Database::rollbackTransaction();
          throw $e;
        }
      }
}