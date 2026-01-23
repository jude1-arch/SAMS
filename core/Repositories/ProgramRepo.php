<?php

namespace Core\Repositories;

use Core\Database;
use PDO;

class ProgramRepo extends Database
{
    public function __construct() {}
    public function selectAll()
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT a.id as program_id, a.code, a.description, b.id as department_id, b.description as department, c.id as campus_id, c.name as campus
                                FROM programs a
                                JOIN departments b ON b.id = a.department_id
                                JOIN campuses c ON c.id = b.campus_id
                             WHERE a.is_active = 1 ORDER BY a.description");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findOneById(int $id)
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT code, description, department_id department FROM programs WHERE id = :id AND is_active = 1");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function existsByIdAndDepartmentId(int $id, int $departmentId): int
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT COUNT(id) FROM programs WHERE id = :id AND department_id = :departmentId AND is_active = 1 LIMIT 1");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->bindParam(":departmentId", $departmentId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchColumn() > 0;
    }

    public function existsById(int $id): int
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT COUNT(id) FROM programs WHERE id = :id AND is_active = 1 LIMIT 1");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchColumn() > 0;
    }

    public function findOneByCode(string $code)
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT id, code, description FROM programs WHERE code = :code AND is_active = 1");
        $stmt->bindParam(":code", $code, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function existsByUniqueFields(string $code, string $description, int $departmentId): int
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT COUNT(id) FROM programs WHERE (code = :code OR description = :description) AND department_id = :departmentId AND is_active = 1 LIMIT 1");
        $stmt->bindParam(":code", $code, PDO::PARAM_STR);
        $stmt->bindParam(":description", $description, PDO::PARAM_STR);
        $stmt->bindParam(":departmentId", $departmentId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchColumn() > 0;
    }


    public function existsByUniqueFieldsExclId(string $code, string $description, int $id, Int $departmentId): int
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT COUNT(id) FROM programs WHERE (code = :code OR description = :description) AND id != :id AND department_id = :departmentId AND is_active = 1 LIMIT 1");
        $stmt->bindParam(":code", $code, PDO::PARAM_STR);
        $stmt->bindParam(":description", $description, PDO::PARAM_STR);
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->bindParam(":departmentId", $departmentId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchColumn() > 0;
    }

    public function findAll(int $limit, int $offset, string $search, string $sortColumn, string $sortOrder, int $campusId = 0, string $departmentCode = "")
    {
        $allowedSort = ['code', 'description', 'department', 'campus'];
        $sortColumn = in_array($sortColumn, $allowedSort) ? "a.$sortColumn" : 'a.code';
        if ($sortColumn === 'a.department') {
            $sortColumn = 'b.code';
        }
        if ($sortColumn === 'a.campus') {
            $sortColumn = 'c.name';
        }
        $sortOrder = strtolower($sortOrder) === 'desc' ? 'DESC' : 'ASC';
        $whereClause = "(a.code LIKE ? OR a.description LIKE ?) AND a.is_active = 1";
        if ($campusId > 0) {
            $whereClause .= " AND c.id = ?";
        }
        if ($departmentCode !== "") {
            $whereClause .= " AND b.code = ?";
        }
        $sql = "SELECT a.id, a.code, a.description, b.code department, c.name campus FROM programs a
                JOIN departments b ON b.id = a.department_id
                JOIN campuses c ON c.id = b.campus_id
                WHERE $whereClause
                ORDER BY $sortColumn $sortOrder
                LIMIT ? OFFSET ?";
        $db = $this->db();
        $stmt = $db->prepare($sql);
        $stmt->bindValue(1, "%$search%", PDO::PARAM_STR);
        $stmt->bindValue(2, "%$search%", PDO::PARAM_STR);
        if ($campusId > 0) {
            $stmt->bindValue(3, $campusId, PDO::PARAM_INT);
            if ($departmentCode > 0) {
                $stmt->bindValue(4, $departmentCode, PDO::PARAM_STR);
                $stmt->bindValue(5, $limit, PDO::PARAM_STR);
                $stmt->bindValue(6, $offset, PDO::PARAM_STR);
            } else {
                $stmt->bindValue(4, $limit, PDO::PARAM_STR);
                $stmt->bindValue(5, $offset, PDO::PARAM_STR);
            }
        } else {
            if ($departmentCode > 0) {
                $stmt->bindValue(3, $departmentCode, PDO::PARAM_STR);
                $stmt->bindValue(4, $limit, PDO::PARAM_STR);
                $stmt->bindValue(5, $offset, PDO::PARAM_STR);
            } else {
                $stmt->bindValue(3, $limit, PDO::PARAM_STR);
                $stmt->bindValue(4, $offset, PDO::PARAM_STR);
            }
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findAllByDepartmentId(int $limit, int $offset, string $search, string $sortColumn, string $sortOrder, int $departmentId)
    {
        $allowedSort = ['code', 'description'];
        $sortColumn = in_array($sortColumn, $allowedSort) ? "$sortColumn" : 'code';
        $sortOrder = strtolower($sortOrder) === 'desc' ? 'DESC' : 'ASC';
        $sql = "SELECT id, code, description, department_id FROM programs
                WHERE (code LIKE ? OR description LIKE ?) AND department_id = ? AND is_active = 1
                ORDER BY $sortColumn $sortOrder
                LIMIT ? OFFSET ?";
        $db = $this->db();
        $stmt = $db->prepare($sql);
        $stmt->bindValue(1, "%$search%", PDO::PARAM_STR);
        $stmt->bindValue(2, "%$search%", PDO::PARAM_STR);
        $stmt->bindValue(3, $departmentId, PDO::PARAM_INT);
        $stmt->bindValue(4, $limit, PDO::PARAM_STR);
        $stmt->bindValue(5, $offset, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findAllByCampusId(int $limit, int $offset, string $search, string $sortColumn, string $sortOrder, int $campusId)
    {
        $allowedSort = ['department', 'code', 'description'];
        $sortColumn = in_array($sortColumn, $allowedSort) ? "a.$sortColumn" : 'a.code';
        if ($sortColumn === 'a.department') {
            $sortColumn = 'b.code';
        }
        $sortOrder = strtolower($sortOrder) === 'desc' ? 'DESC' : 'ASC';
        $sql = "SELECT a.id, a.code, a.description, b.code department FROM programs a
                JOIN departments b ON b.id = a.department_id
                WHERE (a.code LIKE ? OR a.description LIKE ?) AND b.campus_id = ? AND a.is_active = 1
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
    public function count(string $search, int $campusId = 0, string $departmentCode = ""): int
    {
        $sql = "SELECT COUNT(*) as total FROM programs JOIN departments ON departments.id = programs.department_id WHERE (programs.code LIKE ? OR programs.description LIKE ?) AND programs.is_active = 1";
        if ($campusId > 0) {
            $sql .= " AND departments.campus_id = ?";
        }
        if ($departmentCode !== "") {
            $sql .= " AND departments.code = ?";
        }
        $db = $this->db();
        $stmt = $db->prepare($sql);
        $stmt->bindValue(1, "%$search%", PDO::PARAM_STR);
        $stmt->bindValue(2, "%$search%", PDO::PARAM_STR);
        if ($campusId > 0) {
            $stmt->bindValue(3, $campusId, PDO::PARAM_INT);
            if ($departmentCode !== "") {
                $stmt->bindValue(4, $departmentCode, PDO::PARAM_STR);
            }
        } else {
            if ($departmentCode !== "") {
                $stmt->bindValue(3, $departmentCode, PDO::PARAM_STR);
            }
        }
        $stmt->execute();
        return (int)$stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }

    public function countByDepartmentId(string $search, int $departmentId): int
    {
        $sql = "SELECT COUNT(*) as total FROM programs WHERE (code LIKE ? OR description LIKE ?) AND department_id = ? AND is_active = 1";
        $db = $this->db();
        $stmt = $db->prepare($sql);
        $stmt->bindValue(1, "%$search%", PDO::PARAM_STR);
        $stmt->bindValue(2, "%$search%", PDO::PARAM_STR);
        $stmt->bindValue(3, $departmentId, PDO::PARAM_INT);
        $stmt->execute();
        return (int)$stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }

    public function countByCampusId(string $search, int $campusId): int
    {
        $sql = "SELECT COUNT(a.id) as total FROM programs a JOIN departments b ON b.id = a.department_id WHERE (a.code LIKE ? OR a.description LIKE ?) AND b.campus_id = ? AND a.is_active = 1";
        $db = $this->db();
        $stmt = $db->prepare($sql);
        $stmt->bindValue(1, "%$search%", PDO::PARAM_STR);
        $stmt->bindValue(2, "%$search%", PDO::PARAM_STR);
        $stmt->bindValue(3, $campusId, PDO::PARAM_INT);
        $stmt->execute();
        return (int)$stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }

    public function create(string $code, string $description, int $department_id)
    {
        $db = $this->db();
        $stmt = $db->prepare("INSERT INTO programs (code, description, department_id) VALUES (:code, :description, :department_id)");
        $stmt->bindParam(":code", $code, PDO::PARAM_STR);
        $stmt->bindParam(":description", $description, PDO::PARAM_STR);
        $stmt->bindParam(":department_id", $department_id, PDO::PARAM_INT);
        $stmt->execute();
        return $db->lastInsertId();
    }

    public function update(int $id, string $code, string $description, int $departmentId)
    {
        $db = $this->db();
        $stmt = $db->prepare("UPDATE programs SET code = :code, description = :description, department_id = :departmentId WHERE id = :id");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->bindParam(":code", $code, PDO::PARAM_STR);
        $stmt->bindParam(":description", $description, PDO::PARAM_STR);
        $stmt->bindParam(":departmentId", $departmentId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->rowCount();
    }

    public function deleteById(int $id)
    {
        $db = $this->db();
        $stmt = $db->prepare("DELETE FROM programs WHERE id = :id");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->rowCount();
    }

    public function getCodesForSelect()
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT DISTINCT code FROM programs WHERE is_active = 1 ORDER BY code");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function selectAllByDepartmentId($departmentId)
    {
        $db = $this->db();
<<<<<<< HEAD
          $stmt = $db->prepare("SELECT id, description name, code FROM programs WHERE department_id = ? AND is_active = 1");
=======
        $stmt = $db->prepare("SELECT id, description name, code FROM programs WHERE department_id = ? AND is_active = 1");
>>>>>>> 59a3d2134048898fbbdbd23e95e8790795303433
        $stmt->bindValue(1, $departmentId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function selectUniqueCodes()
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT DISTINCT code FROM programs WHERE is_active = 1 ORDER BY code");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function selectUniqueCodesByCampusId(int $campusId)
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT DISTINCT a.code FROM programs a
                              JOIN departments b ON b.id = a.department_id
                              WHERE b.campus_id = ? AND a.is_active = 1
                              ORDER BY a.code");
        $stmt->bindValue(1, $campusId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
