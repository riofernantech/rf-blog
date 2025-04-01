<?php

namespace App\Service;

use App\Domain\Session;
use App\Domain\User;
use App\Repository\SessionRepository;
use App\Repository\UserRepository;

class SessionService
{

    public static string $COOKIE_NAME = "RFBLOG-SESSION";

    private SessionRepository $sessionRepository;
    private UserRepository $userRepository;

    public function __construct(SessionRepository $sessionRepository, UserRepository $userRepository)
    {
        $this->sessionRepository = $sessionRepository;
        $this->userRepository = $userRepository;
    }

    public function create(int $user_id): Session
    {
        $session = Session::create(
            uniqid(),
            $user_id
        );

        $this->sessionRepository->save($session);

        setcookie(self::$COOKIE_NAME, $session->getId(), time() + (60 * 60 * 24 * 30), "/");

        return $session;
    }

    public function destroy()
    {
        $sessionId = $_COOKIE[self::$COOKIE_NAME] ?? '';
        $this->sessionRepository->deleteById($sessionId);

        setcookie(self::$COOKIE_NAME, '', 1, "/");
    }

    public function current(): ?User
    {
        $sessionId = $_COOKIE[self::$COOKIE_NAME] ?? '';

        $session = $this->sessionRepository->findById($sessionId);
        if($session == null){
            return null;
        }

        $user = $this->userRepository->findById($session->getUserId());
        $user->setPassword("");

        return $user;
    }

}