<?php

namespace App\Service;

use App\Config\Database;
use App\Domain\PostMessage;
use App\Model\Posts\PostApprovalRequest;
use App\Model\Posts\PostApprovalResponse;
use App\Repository\UserRepository;
use App\Repository\PostMessageRepository;
use App\Repository\PostRepository;
use App\Exception\DomainException;
use App\Exception\NotFoundException;
use App\Exception\ValidationException;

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

    public function execute(PostApprovalRequest $request): PostApprovalResponse
    {
        try {
            Database::beginTransaction();

            $post = $this->postRepository->findByIdAndUserId($request->postId, $request->userId);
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

            $postMessage = PostMessage::create($post->getId(), $request->message);

            $this->postRepository->update($post);

            if ($this->postMessageRepository->findByPostId($post->getId()) == null) {
                $this->postMessageRepository->save($postMessage);
            } else {
                $this->postMessageRepository->update($postMessage);
            }

            Database::commitTransaction();
            
            return new PostApprovalResponse($post, $messageResponse, 200);
            
        } catch (\Exception $e) {
            Database::rollbackTransaction();
            throw $e;
        }
    }
}