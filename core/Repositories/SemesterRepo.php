<?php

namespace Core\Repositories;

use Core\Database;
use Exception;
use PDO;

class SemesterRepo extends Database
{
    public function __construct() {}

    public function findOneById(int $id)
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT semester, start_year startYear, end_year endYear, is_active isActive FROM semesters WHERE id = :id");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function getIdOfActive()
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT id FROM semesters WHERE is_active = 1");
        $stmt->execute();
        return $stmt->fetch()->id;
    }

    public function getActive()
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT id, semester, start_year, end_year FROM semesters WHERE is_active = 1");
        $stmt->execute();
        return $stmt->fetch();
    }

    public function getAll()
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT id, semester, CONCAT(start_year, '-', end_year) schoolYear, IF(is_active = 1, 'Active', 'Inactive') isActive FROM semesters ORDER BY CONCAT(start_year, '-', end_year) DESC, semester DESC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function existsById(int $id): int
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT COUNT(id) FROM semesters WHERE id = :id LIMIT 1");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchColumn() > 0;
    }

    public function existsByUniqueFields(string $semester, int $startYear, int $endYear): int
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT COUNT(id) FROM semesters WHERE semester = :semester AND start_year = :startYear AND end_year = :endYear");
        $stmt->bindParam(":semester", $semester, PDO::PARAM_STR);
        $stmt->bindParam(":startYear", $startYear, PDO::PARAM_INT);
        $stmt->bindParam(":endYear", $endYear, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchColumn() > 0;
    }


    public function existsByUniqueFieldsExclId(string $semester, int $startYear, int $endYear, int $id): int
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT COUNT(id) FROM semesters WHERE semester = :semester AND start_year = :startYear AND end_year = :endYear AND id != :id");
        $stmt->bindParam(":semester", $semester, PDO::PARAM_STR);
        $stmt->bindParam(":startYear", $startYear, PDO::PARAM_INT);
        $stmt->bindParam(":endYear", $endYear, PDO::PARAM_INT);
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchColumn() > 0;
    }

    public function findAll(int $limit, int $offset, string $search, string $sortColumn, string $sortOrder)
    {
        $allowedSort = ['semester', 'schoolYear'];
        $sortColumn = in_array($sortColumn, $allowedSort) ? "$sortColumn" : 'semester';
        $sortOrder = strtolower($sortOrder) === 'desc' ? 'DESC' : 'ASC';
        if ($sortColumn === 'schoolYear') {
            $sortColumn = "CONCAT(start_year, '-', end_year)";
        }
        $sql = "SELECT semesters.id, semester, CONCAT(start_year, '-', end_year) schoolYear, IF(is_active = 1, 'Active', 'Inactive') isActive, IF(activated_semesters.id IS NOT NULL, 1, 0) isActivated FROM semesters
                LEFT JOIN activated_semesters ON semesters.id = activated_semesters.semester_id
                WHERE (semester LIKE ? OR start_year LIKE ? OR end_year LIKE ?)
                ORDER BY CONCAT(start_year, '-', end_year) DESC, semester DESC
                LIMIT ? OFFSET ?";
        $db = $this->db();
        $stmt = $db->prepare($sql);
        $stmt->bindValue(1, "%$search%", PDO::PARAM_STR);
        $stmt->bindValue(2, "%$search%", PDO::PARAM_STR);
        $stmt->bindValue(3, "%$search%", PDO::PARAM_STR);
        $stmt->bindValue(4, $limit, PDO::PARAM_STR);
        $stmt->bindValue(5, $offset, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function count(string $search): int
    {
        $sql = "SELECT COUNT(*) as total FROM semesters WHERE (semester LIKE ? OR start_year LIKE ? OR end_year LIKE ?)";
        $db = $this->db();
        $stmt = $db->prepare($sql);
        $stmt->bindValue(1, "%$search%", PDO::PARAM_STR);
        $stmt->bindValue(2, "%$search%", PDO::PARAM_STR);
        $stmt->bindValue(3, "%$search%", PDO::PARAM_STR);
        $stmt->execute();
        return (int)$stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }

    public function create(string $semester, int $startYear, int $endYear)
    {
        $db = $this->db();
        $stmt = $db->prepare("INSERT INTO semesters (semester, start_year, end_year) VALUES (:semester, :startYear, :endYear)");
        $stmt->bindParam(":semester", $semester, PDO::PARAM_STR);
        $stmt->bindParam(":startYear", $startYear, PDO::PARAM_INT);
        $stmt->bindParam(":endYear", $endYear, PDO::PARAM_INT);
        $stmt->execute();
        return $db->lastInsertId();
    }

    public function update(string $semester, int $startYear, int $endYear, int $id)
    {
        $db = $this->db();
        $stmt = $db->prepare("UPDATE semesters SET semester = :semester, start_year = :startYear, end_year = :endYear WHERE id = :id");
        $stmt->bindParam(":semester", $semester, PDO::PARAM_STR);
        $stmt->bindParam(":startYear", $startYear, PDO::PARAM_INT);
        $stmt->bindParam(":endYear", $endYear, PDO::PARAM_INT);
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->rowCount();
    }

    public function activate(int $id)
    {
        $db = $this->db();
        try {
            $db->beginTransaction();
            $db->exec("UPDATE semesters SET is_active = 0 WHERE is_active = 1");

            $stmt = $db->prepare("UPDATE semesters SET is_active = 1 WHERE id = :id");
            $stmt->bindParam(":id", $id, PDO::PARAM_INT);
            $stmt->execute();

            $stmt = $db->prepare("INSERT INTO activated_semesters (semester_id) VALUES (:id)");
            $stmt->bindParam(":id", $id, PDO::PARAM_INT);
            $stmt->execute();

            $db->commit();
            return $stmt->rowCount();
        } catch (Exception $e) {
            $db->rollBack();
            throw $e;
        }
    }
}
