<?php

namespace App\Service;

use App\Config\Database;
use App\Domain\PostMessage;
use App\Exception\DomainException;
use App\Exception\NotFoundException;
use App\Exception\ValidationException;
use App\Repository\PostRepository;
use App\Repository\UserRepository;
use App\Repository\PostMessageRepository;
use App\Model\Posts\PostRes;
use App\Model\Posts\PostApprovalReq;

class ApprovalPostService
{
    private PostRepository $postRepository;
    private UserRepository $userRepository;
    private PostMessageRepository $postMessageRepository;

    public function __construct( 
        PostRepository $postRepository,
        UserRepository $userRepository,
        PostMessageRepository $postMessageRepository
    )
    {
        $this->postRepository = $postRepository;
        $this->userRepository = $userRepository;
        $this->postMessageRepository = $postMessageRepository;
    }

    public function execute(PostApprovalReq $request): PostRes
    {
        try {
            Database::beginTransaction();

            $post = $this->postRepository->findById($request->postId);
            if ($post == null) {
                throw new NotFoundException("Post tidak ditemukan");
            }

            $user = $this->userRepository->findById($request->userId);

            if ($user->getRole() === "member") {
                throw new DomainException("Hanya admin yang dapat akses");
            }

            switch ($request->approval) {
                case "approve":
                    $post->approve();
                    $post->publish();
                    $messageResponse = "Post berhasil diapprove";
                    break;
                case "reject":
                    $post->reject();
                    $messageResponse = "Post ditolak";
                    break;
                default:
                    throw new ValidationException("Parameter tidak valid");
            }

            $this->postRepository->update($post);

            $postMessage = $this->postMessageRepository->findByPostId($post->getId());

            if ($postMessage == null) {
                $postMessage = PostMessage::create($post->getId(), $request->message);
                $this->postMessageRepository->save($postMessage);
            } else {
                $postMessage->update($post->getId(), $request->message);
                $this->postMessageRepository->update($postMessage);
            }

            Database::commitTransaction();
            
            return new PostRes($post, $messageResponse, 200);
            
        } catch (\Exception $e) {
            Database::rollbackTransaction();
            throw $e;
        }
    }
}