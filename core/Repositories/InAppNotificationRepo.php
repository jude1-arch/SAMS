<?php

namespace Core\Repositories;

use Core\Database;

class InAppNotificationRepo extends Database
{
    public function findAllByUserId(int $userId)
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT
                                id, title, message, link, is_read, read_at, created_at
                            FROM in_app_notifications
                            WHERE user_id = :userId AND is_read = 0
                            ORDER BY TIMESTAMP(created_at) DESC");
        $stmt->bindValue(":userId", $userId);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function countUnreadByUserId(int $userId)
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT
                                COUNT(id)
                            FROM in_app_notifications
                            WHERE user_id = :userId AND is_read = 0");
        $stmt->bindValue(":userId", $userId);
        $stmt->execute();

        return $stmt->fetchColumn();
    }

    public function create(string $title, string $message, string $link, int $userId)
    {
        $db = $this->db();
        $stmt = $db->prepare("INSERT INTO in_app_notifications
                                (title, message, link, user_id)
                                VALUES
                                (:title, :message, :link, :userId)");
        $stmt->bindValue(":title", $title);
        $stmt->bindValue(":message", $message);
        $stmt->bindValue(":link", $link);
        $stmt->bindValue(":userId", $userId);
        $stmt->execute();

        return $db->lastInsertId();
    }
    public function updateToRead(int $id)
    {
        $db = $this->db();
        $stmt = $db->prepare("UPDATE in_app_notifications
                                SET is_read = 1, read_at = :readAt
                                WHERE id = :id");
        $stmt->bindValue(":readAt", date('Y-m-d H:i:s', strtotime('now')));
        $stmt->bindValue(":id", $id);
        $stmt->execute();

        return $db->lastInsertId();
    }
}
