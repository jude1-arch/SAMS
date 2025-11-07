<?php

namespace Core\Repositories;

use Core\Database;
use PDO;

class FloodControlRepo extends Database
{
    public function __construct() {}

    public function findOneByUserId(int $userId)
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT failed_count, expires_at FROM flood_control WHERE user_id = :userId");
        $stmt->bindParam(":userId", $userId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function findOneByIpAddress(string $ipAddress)
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT failed_count, expires_at FROM flood_control WHERE ip_address = :ipAddress");
        $stmt->bindParam(":ipAddress", $ipAddress, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function create(int|null $userId, string|null $ipAddress, string $expiresAt): bool
    {
        $db = $this->db();
        $stmt = $db->prepare("INSERT INTO
                                flood_control
                                (
                                    user_id,
                                    ip_address,
                                    expires_at
                                ) 
                            VALUES
                                (
                                    :userId,
                                    :ipAddress,
                                    :expiresAt
                                )
                            ");
        $stmt->bindParam(":userId", $userId, PDO::PARAM_INT);
        $stmt->bindParam(":ipAddress", $ipAddress, PDO::PARAM_STR);
        $stmt->bindParam(":expiresAt", $expiresAt, PDO::PARAM_STR);
        return $stmt->execute();
    }

    public function updateByUserId(int $userId, string $expiresAt): int
    {
        $db = $this->db();
        $stmt = $db->prepare("UPDATE
                                flood_control
                                SET
                                    failed_count = failed_count + 1,
                                    expires_at = :expiresAt
                                WHERE
                                    user_id = :userId
                            ");
        $stmt->bindParam(":userId", $userId, PDO::PARAM_INT);
        $stmt->bindParam(":expiresAt", $expiresAt, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->rowCount();
    }

    public function updateByIpAddress(string $ipAddress, string $expiresAt): int
    {
        $db = $this->db();
        $stmt = $db->prepare("UPDATE
                                flood_control
                                SET
                                    failed_count = failed_count + 1,
                                    expires_at = :expiresAt
                                WHERE
                                    ip_address = :ipAddress
                            ");
        $stmt->bindParam(":ipAddress", $ipAddress, PDO::PARAM_STR);
        $stmt->bindParam(":expiresAt", $expiresAt, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->rowCount();
    }

    public function deleteByUserIdAndIpAddress(int|null $userId, string|null $ipAddress): int
    {
        $db = $this->db();
        if ($userId !== null) {
            $stmt = $db->prepare("DELETE FROM
                                flood_control
                                WHERE
                                    user_id = :userId
                            ");
            $stmt->bindParam(":userId", $userId, PDO::PARAM_INT);
            $stmt->execute();
        } else {
            $stmt = $db->prepare("DELETE FROM
                                flood_control
                                WHERE
                                    ip_address = :ipAddress
                            ");
            $stmt->bindParam(":ipAddress", $ipAddress, PDO::PARAM_STR);
            $stmt->execute();
        }

        return $stmt->rowCount();
    }
}
