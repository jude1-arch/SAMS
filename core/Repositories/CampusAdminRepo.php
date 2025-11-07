<?php

namespace Core\Repositories;

use Core\Database;
use PDO;

class CampusAdminRepo extends Database
{
    public function create(array $data)
    {
        $db = $this->db();
        $stmt = $db->prepare("INSERT INTO users
                                (username, password, role_id, campus_id)
                            VALUES
                                (:username, :password, 3, :campusId)");
        $stmt->bindParam(":username", $data['username'], PDO::PARAM_STR);
        $stmt->bindParam(":password", $data['password'], PDO::PARAM_STR);
        $stmt->bindParam(":campusId", $data['campusId'], PDO::PARAM_INT);
        $stmt->execute();
        return (int)$db->lastInsertId();
    }

    public function findOneByUserId(int $userId)
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT
                                a.id,
                                a.username,
                                ap.first_name,
                                ap.middle_name,
                                ap.last_name,
                                a.is_active,
                                a.campus_id campus
                            FROM users a
                            JOIN admin_profile ap ON ap.user_id = a.id
                            JOIN roles b ON b.id = a.role_id
                            WHERE a.id = :userId AND b.name = 'campus_admin'");
        $stmt->bindParam(":userId", $userId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }
}
