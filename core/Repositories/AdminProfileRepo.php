<?php

namespace Core\Repositories;

use Core\Database;
use PDO;

class AdminProfileRepo extends Database
{
    public function findOneByUserId(int $userId)
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT * FROM admin_profile WHERE user_id = :userId");
        $stmt->bindParam(":userId", $userId, PDO::PARAM_INT);
        $stmt->execute([":userId" => $userId]);
        return $stmt->fetch();
    }

    public function existsByName(string $name)
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT
                                COUNT(*) as count
                            FROM admin_profile
                            WHERE CONCAT(first_name, ' ', last_name) = :name");
        $stmt->bindParam(":name", $name, PDO::PARAM_STR);
        $stmt->execute();
        $result = $stmt->fetch();
        return $result && $result->count > 0;
    }

    public function existsByNameExclUserId(string $name, int $userId)
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT
                                COUNT(*) as count
                            FROM admin_profile
                            WHERE CONCAT(first_name, ' ', last_name) = :name AND user_id != :userId");
        $stmt->bindParam(":name", $name, PDO::PARAM_STR);
        $stmt->bindParam(":userId", $userId, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch();
        return $result && $result->count > 0;
    }


    public function create(array $data)
    {
        $db = $this->db();
        $stmt = $db->prepare("INSERT INTO admin_profile
                                (first_name, middle_name, last_name, user_id)
                            VALUES
                                (:firstName, :middleName, :lastName, :userId)");
        $stmt->bindParam(":firstName", $data['firstName'], PDO::PARAM_STR);
        $stmt->bindParam(":middleName", $data['middleName'], PDO::PARAM_STR);
        $stmt->bindParam(":lastName", $data['lastName'], PDO::PARAM_STR);
        $stmt->bindParam(":userId", $data['userId'], PDO::PARAM_INT);
        $stmt->execute();

        return (int)$db->lastInsertId();
    }

    public function updateByUserId(int $userId, array $data)
    {
        $db = $this->db();
        $stmt = $db->prepare("UPDATE admin_profile
                            SET first_name = :firstName,
                                middle_name = :middleName,
                                last_name = :lastName
                            WHERE user_id = :userId");
        $stmt->bindParam(":firstName", $data['firstName'], PDO::PARAM_STR);
        $stmt->bindParam(":middleName", $data['middleName'], PDO::PARAM_STR);
        $stmt->bindParam(":lastName", $data['lastName'], PDO::PARAM_STR);
        $stmt->bindParam(":userId", $userId, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
