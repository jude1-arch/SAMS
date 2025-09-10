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
        $stmt = $db->prepare("SELECT a.*, b.name as role, c.name as campus FROM users a JOIN roles b ON b.id = a.role_id JOIN campuses c ON c.id = a.campus_id WHERE a.username = :username");
        $stmt->bindParam(":username", $username, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch();
    }
}
