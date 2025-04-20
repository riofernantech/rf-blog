<?php

namespace App\Repository;

use App\Domain\PostMessage;

class PostMessageRepository
{
    private \PDO $connection;

    public function __construct(\PDO $connection)
    {
        $this->connection = $connection;
    }

    public function save(PostMessage $postMessage): PostMessage
    {
        $statement = $this->connection->prepare(
            "INSERT INTO post_message(post_id, body, is_read, created_at) VALUES (?, ?, ?, ?)"
        );
        $statement->execute([
            $postMessage->getPostId(),
            $postMessage->getBody(),
            $postMessage->isRead(),
            $postMessage->getCreatedAt()
        ]);
        return $postMessage;
    }

    public function update(PostMessage $postMessage): PostMessage
    {
        try {
            $statement = $this->connection->prepare(
                "UPDATE post_message SET post_id = ?, body = ?, is_read = ?, created_at = ? WHERE id = ?"
            );
            $statement->execute([
                $postMessage->getPostId(),
                $postMessage->getBody(),
                $postMessage->isRead(),
                $postMessage->getCreatedAt(),
                $postMessage->getId()
            ]);
            return $postMessage;
        } catch (\Exception $e) {
            throw $e;
        }
    } 
    
    public function findById(int $id): ?PostMessage
    {
        $statement = $this->connection->prepare("SELECT id, post_id, body, is_read, created_at FROM post_message WHERE id = ?");
        $statement->execute([$id]);

        try {
            if($row = $statement->fetch()){
                return PostMessage::fromArray($row);
            }else{
                return null;
            }
        } finally {
            $statement->closeCursor();
        }
    }

    public function findByPostId(int $post_id): ?PostMessage
    {
        $statement = $this->connection->prepare(
            "SELECT id, post_id, body, is_read, created_at FROM post_message WHERE post_id = ?"
        );
        $statement->execute([$post_id]);

        try {
            if($row = $statement->fetch()){
                return PostMessage::fromArray($row);
            }else{
                return null;
            }
        } finally {
            $statement->closeCursor();
        }
    }

    public function deleteById(int $id): bool
    {
        try {
            $statement = $this->connection->prepare("DELETE FROM post_message WHERE id = ?");
            $statement->execute([$id]);
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    public function deleteByPostId(int $post_id): bool
    {
        try {
            $statement = $this->connection->prepare("DELETE FROM post_message WHERE post_id = ?");
            $statement->execute([$post_id]);
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    public function deleteAll(): void
    {
        $this->connection->exec("DELETE FROM post_message");
    }

}