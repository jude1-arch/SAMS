<?php

namespace Core\Repositories;

use Core\Database;
use PDO;

class RequirementTypeRepo extends Database
{
    public function __construct() {}

    public function findAll()
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT id, name FROM requirement_types");
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function getIdInNames(string $name)
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT id FROM requirement_types WHERE name IN (:name)");
        $stmt->bindParam(":name", $name, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetch();
    }

    public function getIdByName(string $name)
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT id FROM requirement_types WHERE name = :name");
        $stmt->bindParam(":name", $name, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetch();
    }

    public function create(string $name, string $normalizedName)
    {
        $db = $this->db();
        $stmt = $db->prepare("INSERT INTO requirement_types (name, normalized_name) VALUES (:name, :normalizedName)");
        $stmt->bindParam(":name", $name, PDO::PARAM_STR);
        $stmt->bindParam(":normalizedName", $normalizedName, PDO::PARAM_STR);
        $stmt->execute();
        return $db->lastInsertId();
    }
}
