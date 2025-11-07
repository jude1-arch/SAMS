<?php

namespace Core\Repositories;

use Core\Database;

class ReligionRepo extends Database
{

    public function __construct() {}

    public function selectAll()
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT
                                id,
                                name
                            FROM religions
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
                            FROM religions
                            ORDER BY id");
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
