<?php

namespace Core\Repositories;

use Core\Database;
use PDO;

class UserRepo extends Database
{

    public function __construct() {}

    public function findOneByUsername(string $username)
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT
                                a.*,
                                b.name as role,
                                c.name as campus
                            FROM users a
                            JOIN roles b ON b.id = a.role_id
                            LEFT JOIN campuses c ON c.id = a.campus_id
                            WHERE a.username = :username");
        $stmt->bindParam(":username", $username, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function getUserIdByCampusIdAndRole(int $campusId, string $roleName)
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT
                                a.id
                            FROM users a
                            JOIN roles b ON b.id = a.role_id
                            WHERE
                                a.campus_id = :campusId AND
                                b.name = :roleName");
        $stmt->bindValue(":campusId", $campusId,);
        $stmt->bindValue(":roleName", $roleName,);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getUserIdByRoleName(string $roleName)
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT
                                a.id
                            FROM users a
                            JOIN roles b ON b.id = a.role_id
                            WHERE
                                b.name = :roleName");
        $stmt->bindValue(":roleName", $roleName,);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
