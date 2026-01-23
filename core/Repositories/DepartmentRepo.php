<?php

namespace Core\Repositories;

use Core\Database;
use PDO;

class DepartmentRepo extends Database
{
    public function __construct()
    {
    }

    public function findOneById(int $id)
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT code, description FROM departments WHERE id = :id AND is_active = 1");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function existsByIdAndCampusId(int $id, int $campusId): int
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT COUNT(id) FROM departments WHERE id = :id AND campus_id = :campusId AND is_active = 1 LIMIT 1");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->bindParam(":campusId", $campusId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchColumn() > 0;
    }

    public function findOneByCode(string $code)
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT id, code, description FROM departments WHERE code = :code AND is_active = 1");
        $stmt->bindParam(":code", $code, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function existsByUniqueFields(string $code, string $description, int $campusId): int
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT COUNT(id) FROM departments WHERE (code = :code OR description = :description) AND campus_id = :campusId AND is_active = 1 LIMIT 1");
        $stmt->bindParam(":code", $code, PDO::PARAM_STR);
        $stmt->bindParam(":description", $description, PDO::PARAM_STR);
        $stmt->bindParam(":campusId", $campusId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchColumn() > 0;
    }


    public function existsByUniqueFieldsExclId(string $code, string $description, int $id, Int $campusId): int
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT COUNT(id) FROM departments WHERE (code = :code OR description = :description) AND id != :id AND campus_id = :campusId AND is_active = 1 LIMIT 1");
        $stmt->bindParam(":code", $code, PDO::PARAM_STR);
        $stmt->bindParam(":description", $description, PDO::PARAM_STR);
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->bindParam(":campusId", $campusId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchColumn() > 0;
    }

    public function findAll(int $limit, int $offset, string $search, string $sortColumn, string $sortOrder, int $campusId = 0)
    {
        $allowedSort = ['code', 'description', 'campus'];
        $sortColumn = in_array($sortColumn, $allowedSort) ? "a.$sortColumn" : 'a.code';
        if ($sortColumn === 'a.campus') {
            $sortColumn = 'b.name';
        }
        $sortOrder = strtolower($sortOrder) === 'desc' ? 'DESC' : 'ASC';
        $whereClause = "(a.code LIKE ? OR a.description LIKE ?) AND a.is_active = 1";
        if ($campusId > 0) {
            $whereClause .= " AND a.campus_id = ?";
        }
        $sql = "SELECT a.id, a.code, a.description, b.name campus FROM departments a
                JOIN campuses b ON b.id = a.campus_id
                WHERE $whereClause
                ORDER BY $sortColumn $sortOrder
                LIMIT ? OFFSET ?";
        $db = $this->db();
        $stmt = $db->prepare($sql);
        $stmt->bindValue(1, "%$search%", PDO::PARAM_STR);
        $stmt->bindValue(2, "%$search%", PDO::PARAM_STR);
        if ($campusId > 0) {
            $stmt->bindValue(3, $campusId, PDO::PARAM_INT);
            $stmt->bindValue(4, $limit, PDO::PARAM_STR);
            $stmt->bindValue(5, $offset, PDO::PARAM_STR);
        } else {
            $stmt->bindValue(3, $limit, PDO::PARAM_STR);
            $stmt->bindValue(4, $offset, PDO::PARAM_STR);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findAllByCampusId(int $limit, int $offset, string $search, string $sortColumn, string $sortOrder, int $campusId)
    {
        $allowedSort = ['code', 'description'];
        $sortColumn = in_array($sortColumn, $allowedSort) ? "$sortColumn" : 'code';
        $sortOrder = strtolower($sortOrder) === 'desc' ? 'DESC' : 'ASC';
        $sql = "SELECT id, code, description, campus_id FROM departments
                WHERE (code LIKE ? OR description LIKE ?) AND campus_id = ? AND is_active = 1
                ORDER BY $sortColumn $sortOrder
                LIMIT ? OFFSET ?";
        $db = $this->db();
        $stmt = $db->prepare($sql);
        $stmt->bindValue(1, "%$search%", PDO::PARAM_STR);
        $stmt->bindValue(2, "%$search%", PDO::PARAM_STR);
        $stmt->bindValue(3, $campusId, PDO::PARAM_INT);
        $stmt->bindValue(4, $limit, PDO::PARAM_STR);
        $stmt->bindValue(5, $offset, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function selectAllByCampusId(int $campusId)
    {
        $sql = "SELECT id, code FROM departments
                WHERE campus_id = ? AND is_active = 1
                ORDER BY code";
        $db = $this->db();
        $stmt = $db->prepare($sql);
        $stmt->bindValue(1, $campusId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function selectIdCode()
    {
        $sql = "SELECT id, code FROM departments
                WHERE is_active = 1
                ORDER BY code";
        $db = $this->db();
        $stmt = $db->query($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function selectUniqueCodes()
    {
        $sql = "SELECT DISTINCT id, code FROM departments
                WHERE is_active = 1
                ORDER BY code";
        $db = $this->db();
        $stmt = $db->query($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function selectUniqueCodesByCampusId(int $campusId)
    {
        $sql = "SELECT DISTINCT id, code FROM departments
                WHERE is_active = 1 AND campus_id = ?
                ORDER BY code";
        $db = $this->db();
        $stmt = $db->prepare($sql);
        $stmt->bindValue(1, $campusId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function selectAll()
    {
        $sql = "SELECT a.id as department_id, a.code, a.description, b.id as campus_id, b.name as campus FROM departments a
                JOIN campuses b ON b.id = a.campus_id
                WHERE a.is_active = 1
                ORDER BY a.code";
        $db = $this->db();
        $stmt = $db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function count(string $search, int $campusId = 0): int
    {
        $sql = "SELECT COUNT(*) as total FROM departments WHERE (code LIKE ? OR description LIKE ?) AND is_active = 1";
        if ($campusId > 0) {
            $sql .= " AND campus_id = ?";
        }
        $db = $this->db();
        $stmt = $db->prepare($sql);
        $stmt->bindValue(1, "%$search%", PDO::PARAM_STR);
        $stmt->bindValue(2, "%$search%", PDO::PARAM_STR);
        if ($campusId > 0) {
            $stmt->bindValue(3, $campusId, PDO::PARAM_INT);
        }
        $stmt->execute();
        return (int)$stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }

    public function countByCampusId(string $search, int $campusId): int
    {
        $sql = "SELECT COUNT(*) as total FROM departments WHERE (code LIKE ? OR description LIKE ?) AND campus_id = ? AND is_active = 1";
        $db = $this->db();
        $stmt = $db->prepare($sql);
        $stmt->bindValue(1, "%$search%", PDO::PARAM_STR);
        $stmt->bindValue(2, "%$search%", PDO::PARAM_STR);
        $stmt->bindValue(3, $campusId, PDO::PARAM_INT);
        $stmt->execute();
        return (int)$stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }

    public function create(string $code, string $description, int $campus_id)
    {
        $db = $this->db();
        $stmt = $db->prepare("INSERT INTO departments (code, description, campus_id) VALUES (:code, :description, :campus_id)");
        $stmt->bindParam(":code", $code, PDO::PARAM_STR);
        $stmt->bindParam(":description", $description, PDO::PARAM_STR);
        $stmt->bindParam(":campus_id", $campus_id, PDO::PARAM_INT);
        $stmt->execute();
        return $db->lastInsertId();
    }

    public function update(int $id, string $code, string $description)
    {
        $db = $this->db();
        $stmt = $db->prepare("UPDATE departments SET code = :code, description = :description WHERE id = :id");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->bindParam(":code", $code, PDO::PARAM_STR);
        $stmt->bindParam(":description", $description, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->rowCount();
    }

    public function deleteById(int $id)
    {
        $db = $this->db();
        $stmt = $db->prepare("DELETE FROM departments WHERE id = :id");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->rowCount();
    }

    public function getCodesForSelect()
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT DISTINCT code FROM departments WHERE is_active = 1 ORDER BY code");
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
