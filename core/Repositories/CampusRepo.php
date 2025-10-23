<?php

namespace Core\Repositories;

use Core\Database;
use PDO;

class CampusRepo extends Database
{
    public function __construct() {}

    public function selectAll()
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT id, name, address FROM campuses WHERE is_active = 1 ORDER BY name ASC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findOneById(int $id)
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT name, address FROM campuses WHERE id = :id AND is_active = 1 LIMIT 1");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function existsById(int $id): int
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT COUNT(id) FROM campuses WHERE id = :id AND is_active = 1 LIMIT 1");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchColumn() > 0;
    }

    public function findOneByName(string $name)
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT id, name, address FROM campuses WHERE name = :name AND is_active = 1");
        $stmt->bindParam(":name", $name, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function existsByName(string $name): int
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT COUNT(id) FROM campuses WHERE name = :name AND is_active = 1 LIMIT 1");
        $stmt->bindParam(":name", $name, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchColumn() > 0;
    }


    public function existsByNameExcludingId(string $name, int $id): int
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT COUNT(id) FROM campuses WHERE name = :name AND id != :id AND is_active = 1 LIMIT 1");
        $stmt->bindParam(":name", $name, PDO::PARAM_STR);
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchColumn() > 0;
    }

    public function findAll(int $limit, int $offset, string $search, string $sortColumn, string $sortOrder)
    {
        $allowedSort = ['name', 'address'];
        $sortColumn = in_array($sortColumn, $allowedSort) ? $sortColumn : 'name';
        $sortOrder = strtolower($sortOrder) === 'desc' ? 'DESC' : 'ASC';
        $sql = "SELECT id, name, address FROM campuses 
                WHERE (name LIKE ? OR address LIKE ?) AND is_active = 1
                ORDER BY $sortColumn $sortOrder
                LIMIT ? OFFSET ?";
        $db = $this->db();
        $stmt = $db->prepare($sql);
        $stmt->bindValue(1, "%$search%", PDO::PARAM_STR);
        $stmt->bindValue(2, "%$search%", PDO::PARAM_STR);
        $stmt->bindValue(3, $limit, PDO::PARAM_STR);
        $stmt->bindValue(4, $offset, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getNamesForSelect()
    {
        $sql = "SELECT name FROM campuses 
                ORDER BY name ASC";
        $db = $this->db();
        $stmt = $db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public function getIdNamesForSelect()
    {
        $sql = "SELECT id, name FROM campuses 
                ORDER BY name ASC";
        $db = $this->db();
        $stmt = $db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function count(string $search): int
    {
        $sql = "SELECT COUNT(*) as total FROM campuses WHERE (name LIKE ? OR address LIKE ?) AND is_active = 1";
        $db = $this->db();
        $stmt = $db->prepare($sql);
        $stmt->bindValue(1, "%$search%", PDO::PARAM_STR);
        $stmt->bindValue(2, "%$search%", PDO::PARAM_STR);
        $stmt->execute();
        return (int)$stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }

    public function create(string $name, string $address)
    {
        $db = $this->db();
        $stmt = $db->prepare("INSERT INTO campuses (name, address) VALUES (:name, :address)");
        $stmt->bindParam(":name", $name, PDO::PARAM_STR);
        $stmt->bindParam(":address", $address, PDO::PARAM_STR);
        $stmt->execute();
        return $db->lastInsertId();
    }

    public function update(int $id, string $name, string $address)
    {
        $db = $this->db();
        $stmt = $db->prepare("UPDATE campuses SET name = :name, address = :address WHERE id = :id");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->bindParam(":name", $name, PDO::PARAM_STR);
        $stmt->bindParam(":address", $address, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->rowCount();
    }

    public function deleteById(int $id)
    {
        $db = $this->db();
        $stmt = $db->prepare("DELETE FROM campuses WHERE id = :id");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->rowCount();
    }
}
