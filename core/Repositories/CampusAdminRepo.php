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
}
