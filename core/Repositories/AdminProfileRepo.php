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
}
