<?php

namespace Core\Repositories;

use Core\Database;

class CivilStatusRepo extends Database
{

    public function __construct() {}

    public function selectAll()
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT
                                id,
                                name
                            FROM civil_statuses
                            ORDER BY id");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findAll()
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT
                                id,
                                name
                            FROM civil_statuses
                            ORDER BY id");
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
