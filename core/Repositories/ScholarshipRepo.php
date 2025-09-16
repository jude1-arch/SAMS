<?php

namespace Core\Repositories;

use Core\Database;
use Exception;
use PDO;

class ScholarshipRepo extends Database
{
    public function __construct() {}

    public function findAll(int $limit, int $offset, string $search, string $sortColumn, string $sortOrder)
    {
        $allowedSort = ['name', 'deadline', 'amount', 'sponsor'];
        $sortColumn = in_array($sortColumn, $allowedSort) ? "$sortColumn" : 'id';
        $sortOrder = strtolower($sortOrder) === 'desc' ? 'DESC' : 'ASC';
        $sql = "SELECT
                    a.id,
                    a.name,
                    a.details,
                    DATE_FORMAT(a.deadline, '%M %d, %Y') deadline,
                    FORMAT(a.amount, 2) amount,
                    a.sponsor,
                    a.type,
                    a.is_renewable,
                    a.is_exclusive,
                    a.is_active,
                    a.offer_type,
                    b.name campus,
                    CONCAT(c.semester, ' sem, ', c.start_year, '-', c.end_year) schoolYear,
                    GROUP_CONCAT(
                        e.name
                        SEPARATOR '|'
                    ) requirements
                FROM scholarships a
                JOIN campuses b ON b.id = a.campus_id
                JOIN semesters c ON c.id = a.semester_id
                LEFT JOIN scholarship_requirements d ON d.scholarship_id = a.id
                LEFT JOIN requirement_types e ON e.id = d.requirement_type_id
                WHERE 
                    (a.name LIKE ? OR a.details LIKE ? OR a.sponsor LIKE ? OR b.name LIKE ?)
                GROUP BY a.id, b.name, c.semester, c.start_year, c.end_year
                ORDER BY $sortColumn $sortOrder
                LIMIT ? OFFSET ?";
        $db = $this->db();
        $stmt = $db->prepare($sql);
        $stmt->bindValue(1, "%$search%", PDO::PARAM_STR);
        $stmt->bindValue(2, "%$search%", PDO::PARAM_STR);
        $stmt->bindValue(3, "%$search%", PDO::PARAM_STR);
        $stmt->bindValue(4, "%$search%", PDO::PARAM_STR);
        $stmt->bindValue(5, $limit, PDO::PARAM_STR);
        $stmt->bindValue(6, $offset, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findAllByCampusId(int $limit, int $offset, string $search, string $sortColumn, string $sortOrder, int $campusId)
    {
        $allowedSort = ['name', 'deadline', 'amount', 'sponsor'];
        $sortColumn = in_array($sortColumn, $allowedSort) ? "$sortColumn" : 'id';
        $sortOrder = strtolower($sortOrder) === 'desc' ? 'DESC' : 'ASC';
        $sql = "SELECT
                    a.id,
                    a.name,
                    a.details,
                    a.deadline,
                    a.amount,
                    a.sponsor,
                    a.type,
                    a.is_renewable,
                    a.is_exclusive,
                    a.is_active,
                    a.offer_type,
                    b.name campus,
                    CONCAT(c.semester, ' sem, ', c.start_year, '-', c.end_year) schoolYear,
                    GROUP_CONCAT(
                        e.name
                        SEPARATOR '|'
                    ) requirements
                FROM scholarships a
                JOIN campuses b ON b.id = a.campus_id
                JOIN semesters c ON c.id = a.semester_id
                LEFT JOIN scholarship_requirements d ON d.scholarship_id = a.id
                LEFT JOIN requirement_types e ON e.id = d.requirement_type_id
                WHERE 
                    (a.name LIKE ? OR a.details LIKE ? OR a.sponsor LIKE ? OR b.name LIKE ?) AND a.campus_id = :campusId
                GROUP BY a.id, b.name, c.semester, c.start_year, c.end_year
                ORDER BY $sortColumn $sortOrder
                LIMIT ? OFFSET ?";
        $db = $this->db();
        $stmt = $db->prepare($sql);
        $stmt->bindValue(1, "%$search%", PDO::PARAM_STR);
        $stmt->bindValue(2, "%$search%", PDO::PARAM_STR);
        $stmt->bindValue(3, "%$search%", PDO::PARAM_STR);
        $stmt->bindValue(4, "%$search%", PDO::PARAM_STR);
        $stmt->bindValue(5, $campusId, PDO::PARAM_INT);
        $stmt->bindValue(6, $limit, PDO::PARAM_STR);
        $stmt->bindValue(7, $offset, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function studentVFindAllByCampusId(int $campusId, string $studentIdNo = "")
    {
        $sql = "SELECT
                    id,
                    name,
                    description,
                    sponsor,
                    `type`,
                    offer_type,
                    deadline,
                    display_image_path
                FROM scholarships
                WHERE campus_id = :campusId AND is_active = 1 AND
                id NOT IN (SELECT scholarship_id FROM applications WHERE student_id_no = :studentIdNo)
                ORDER BY created_at DESC";
        $db = $this->db();
        $stmt = $db->prepare($sql);
        $stmt->bindValue(":campusId", $campusId, PDO::PARAM_INT);
        $stmt->bindValue(":studentIdNo", $studentIdNo, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function studentVFindOneById(int $id)
    {
        $sql = "SELECT
                    a.id,
                    a.name,
                    a.details,
                    a.description,
                    a.deadline,
                    a.amount,
                    a.sponsor,
                    a.`type`,
                    a.is_renewable,
                    a.is_exclusive,
                    a.offer_type,
                    a.display_image_path,
                    CONCAT(c.semester, ' semester, Academic Year ', c.start_year, '-', c.end_year) ay,
                    GROUP_CONCAT(
                        e.name
                        SEPARATOR '|'
                    ) requirements
                FROM scholarships a
                JOIN semesters c ON c.id = a.semester_id
                LEFT JOIN scholarship_requirements d ON d.scholarship_id = a.id
                LEFT JOIN requirement_types e ON e.id = d.requirement_type_id
                WHERE a.id = :id AND a.is_active = 1
                GROUP BY a.id";
        $db = $this->db();
        $stmt = $db->prepare($sql);
        $stmt->bindValue(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function findOneById(int $id)
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT
                                a.name,
                                a.details,
                                a.description,
                                DATE_FORMAT(a.deadline, '%M %d, %Y') deadline,
                                FORMAT(a.amount, 2) amount,
                                a.deadline uDeadline,
                                a.amount uAmount,
                                a.sponsor,
                                a.type,
                                a.is_renewable,
                                a.is_exclusive,
                                a.is_active,
                                a.offer_type,
                                b.name campus,
                                CONCAT(c.semester, ' sem, ', c.start_year, '-', c.end_year) schoolYear,
                                GROUP_CONCAT(
                                    e.name
                                    SEPARATOR '|'
                                ) requirements
                            FROM scholarships a
                            JOIN campuses b ON b.id = a.campus_id
                            JOIN semesters c ON c.id = a.semester_id
                            LEFT JOIN scholarship_requirements d ON d.scholarship_id = a.id
                            LEFT JOIN requirement_types e ON e.id = d.requirement_type_id
                            WHERE a.id = :id
                            GROUP BY a.id
                            ");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function count(string $search)
    {
        $sql = "SELECT COUNT(*) as total FROM scholarships a
                JOIN campuses b ON b.id = a.campus_id
                JOIN semesters c ON c.id = a.semester_id
                WHERE (a.name LIKE ? OR a.details LIKE ? OR a.sponsor LIKE ? OR b.name LIKE ?)";
        $db = $this->db();
        $stmt = $db->prepare($sql);
        $stmt->bindValue(1, "%$search%", PDO::PARAM_STR);
        $stmt->bindValue(2, "%$search%", PDO::PARAM_STR);
        $stmt->bindValue(3, "%$search%", PDO::PARAM_STR);
        $stmt->bindValue(4, "%$search%", PDO::PARAM_STR);
        $stmt->execute();
        return (int)$stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }

    public function countByCampusId(string $search, int $campusId)
    {
        $sql = "SELECT COUNT(*) as total FROM scholarships a
                JOIN campuses b ON b.id = a.campus_id
                JOIN semesters c ON c.id = a.semester_id
                WHERE (a.name LIKE ? OR a.details LIKE ? OR a.sponsor LIKE ? OR b.name LIKE ?) AND a.campus_id = ?";
        $db = $this->db();
        $stmt = $db->prepare($sql);
        $stmt->bindValue(1, "%$search%", PDO::PARAM_STR);
        $stmt->bindValue(2, "%$search%", PDO::PARAM_STR);
        $stmt->bindValue(3, "%$search%", PDO::PARAM_STR);
        $stmt->bindValue(4, "%$search%", PDO::PARAM_STR);
        $stmt->bindValue(5, $campusId, PDO::PARAM_INT);
        $stmt->execute();
        return (int)$stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }

    public function existsById($id)
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT COUNT(id) FROM scholarships WHERE id = :id LIMIT 1");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchColumn() > 0;
    }

    public function existsByUniqueFields(string $name, string $type, string $offerType)
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT COUNT(id) FROM scholarships WHERE name = :name AND type = :type AND offer_type = :offerType");
        $stmt->bindParam(":name", $name, PDO::PARAM_STR);
        $stmt->bindParam(":type", $type, PDO::PARAM_STR);
        $stmt->bindParam(":offerType", $offerType, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchColumn() > 0;
    }

    public function existsByUniqueFieldsAndCampusId(string $name, string $type, string $offerType, int $campusId)
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT COUNT(id) FROM scholarships WHERE name = :name AND type = :type AND offer_type = :offerType AND campus_id = :campusId");
        $stmt->bindParam(":name", $name, PDO::PARAM_STR);
        $stmt->bindParam(":type", $type, PDO::PARAM_STR);
        $stmt->bindParam(":offerType", $offerType, PDO::PARAM_STR);
        $stmt->bindParam(":campusId", $campusId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchColumn() > 0;
    }

    public function existsByUniqueFieldsExclId(string $name, string $type, string $offerType, int $id)
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT COUNT(id) FROM scholarships WHERE name = :name AND type = :type AND offer_type = :offerType AND id != :id");
        $stmt->bindParam(":name", $name, PDO::PARAM_STR);
        $stmt->bindParam(":type", $type, PDO::PARAM_STR);
        $stmt->bindParam(":offerType", $offerType, PDO::PARAM_STR);
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchColumn() > 0;
    }

    public function existsByUniqueFieldsAndCampusIdExclId(string $name, string $type, string $offerType, int $id, int $campusId)
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT COUNT(id) FROM scholarships WHERE name = :name AND type = :type AND offer_type = :offerType AND id != :id AND campus_id = :campusId");
        $stmt->bindParam(":name", $name, PDO::PARAM_STR);
        $stmt->bindParam(":type", $type, PDO::PARAM_STR);
        $stmt->bindParam(":offerType", $offerType, PDO::PARAM_STR);
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->bindParam(":campusId", $campusId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchColumn() > 0;
    }

    public function create(string $name, string $description, string $details, string $deadline, string $amount, string $sponsor, string $type, int $isRenewable, int $isExclusive, string $offerType, int $campusId, array $requirements)
    {
        $db = $this->db();
        try {
            $db->beginTransaction();
            $scholarshipSql = "INSERT INTO
                                    scholarships 
                                    (name, description, details, deadline, amount, sponsor, `type`, is_renewable, is_exclusive, offer_type, campus_id, semester_id)
                                VALUES 
                                    (:name, :description, :details, :deadline, :amount, :sponsor, :type, :isRenewable, :isExclusive, :offerType, :campusId, (SELECT id FROM semesters WHERE is_active = 1 LIMIT 1))";
            $scholarshipStmt = $db->prepare($scholarshipSql);
            $scholarshipStmt->bindParam(":name", $name, PDO::PARAM_STR);
            $scholarshipStmt->bindParam(":description", $description, PDO::PARAM_STR);
            $scholarshipStmt->bindParam(":details", $details, PDO::PARAM_STR);
            $scholarshipStmt->bindParam(":deadline", $deadline, PDO::PARAM_STR);
            $scholarshipStmt->bindParam(":amount", $amount);
            $scholarshipStmt->bindParam(":sponsor", $sponsor, PDO::PARAM_STR);
            $scholarshipStmt->bindParam(":type", $type, PDO::PARAM_STR);
            $scholarshipStmt->bindParam(":isRenewable", $isRenewable, PDO::PARAM_INT);
            $scholarshipStmt->bindParam(":isExclusive", $isExclusive, PDO::PARAM_INT);
            $scholarshipStmt->bindParam(":offerType", $offerType, PDO::PARAM_STR);
            $scholarshipStmt->bindParam(":campusId", $campusId, PDO::PARAM_INT);
            $scholarshipStmt->execute();

            $scholarshipId = $db->lastInsertId();
            $requirementTypeRepo = new RequirementTypeRepo();
            $requirementsArr = [];
            foreach ($requirements as $req) {
                $existing = $requirementTypeRepo->getIdByName($req);
                if ($existing === false) {
                    $requirementsArr[] = [
                        0,
                        $scholarshipId,
                        $requirementTypeRepo->create($req, str_replace(" ", "_", $req)),
                    ];
                } else {
                    $requirementsArr[] = [
                        0,
                        $scholarshipId,
                        $existing->id
                    ];
                }
            }
            if (!empty($requirementsArr)) {
                $placeholders = [];
                $values = [];

                foreach ($requirementsArr as $req) {
                    $placeholders[] = "(?, ?, ?)";
                    $values[] = $req[0];
                    $values[] = $req[1];
                    $values[] = $req[2];
                }

                $scholarshipRequirementsSql = " INSERT INTO scholarship_requirements (is_optional, scholarship_id, requirement_type_id)
                                                VALUES " . implode(", ", $placeholders);
                $scholarshipRequirementsStmt = $db->prepare($scholarshipRequirementsSql);
                $scholarshipRequirementsStmt->execute($values);
            }

            $db->commit();
            return true;
        } catch (Exception $e) {
            $db->rollBack();
            throw $e;
        }
    }

    public function update(
        int $scholarshipId,
        string $name,
        string $description,
        string $details,
        string $deadline,
        string $amount,
        string $sponsor,
        string $type,
        int $isRenewable,
        int $isExclusive,
        string $offerType,
        int $campusId,
        array $requirements
    ) {
        $db = $this->db();
        try {
            $db->beginTransaction();

            $scholarshipSql = "UPDATE scholarships
                           SET name = :name,
                               description = :description,
                               details = :details,
                               deadline = :deadline,
                               amount = :amount,
                               sponsor = :sponsor,
                               `type` = :type,
                               is_renewable = :isRenewable,
                               is_exclusive = :isExclusive,
                               offer_type = :offerType,
                               campus_id = :campusId
                           WHERE id = :scholarshipId";
            $scholarshipStmt = $db->prepare($scholarshipSql);
            $scholarshipStmt->bindParam(":scholarshipId", $scholarshipId, PDO::PARAM_INT);
            $scholarshipStmt->bindParam(":name", $name, PDO::PARAM_STR);
            $scholarshipStmt->bindParam(":description", $description, PDO::PARAM_STR);
            $scholarshipStmt->bindParam(":details", $details, PDO::PARAM_STR);
            $scholarshipStmt->bindParam(":deadline", $deadline, PDO::PARAM_STR);
            $scholarshipStmt->bindParam(":amount", $amount);
            $scholarshipStmt->bindParam(":sponsor", $sponsor, PDO::PARAM_STR);
            $scholarshipStmt->bindParam(":type", $type, PDO::PARAM_STR);
            $scholarshipStmt->bindParam(":isRenewable", $isRenewable, PDO::PARAM_INT);
            $scholarshipStmt->bindParam(":isExclusive", $isExclusive, PDO::PARAM_INT);
            $scholarshipStmt->bindParam(":offerType", $offerType, PDO::PARAM_STR);
            $scholarshipStmt->bindParam(":campusId", $campusId, PDO::PARAM_INT);
            $scholarshipStmt->execute();

            $deleteSql = "DELETE FROM scholarship_requirements WHERE scholarship_id = :scholarshipId";
            $deleteStmt = $db->prepare($deleteSql);
            $deleteStmt->bindParam(":scholarshipId", $scholarshipId, PDO::PARAM_INT);
            $deleteStmt->execute();

            $requirementTypeRepo = new RequirementTypeRepo();
            $requirementsArr = [];
            foreach ($requirements as $req) {
                $existing = $requirementTypeRepo->getIdByName($req);
                if ($existing === false) {
                    $requirementsArr[] = [
                        0,
                        $scholarshipId,
                        $requirementTypeRepo->create($req, str_replace(" ", "_", $req)),
                    ];
                } else {
                    $requirementsArr[] = [
                        0,
                        $scholarshipId,
                        $existing->id
                    ];
                }
            }

            if (!empty($requirementsArr)) {
                $placeholders = [];
                $values = [];

                foreach ($requirementsArr as $req) {
                    $placeholders[] = "(?, ?, ?)";
                    $values[] = $req[0];
                    $values[] = $req[1];
                    $values[] = $req[2];
                }

                $scholarshipRequirementsSql = "INSERT INTO scholarship_requirements 
                                           (is_optional, scholarship_id, requirement_type_id)
                                           VALUES " . implode(", ", $placeholders);
                $scholarshipRequirementsStmt = $db->prepare($scholarshipRequirementsSql);
                $scholarshipRequirementsStmt->execute($values);
            }

            $db->commit();
            return $scholarshipRequirementsStmt->rowCount();
        } catch (Exception $e) {
            $db->rollBack();
            throw $e;
        }
    }

    public function activate(int $id)
    {
        $db = $this->db();
        $stmt = $db->prepare("UPDATE scholarships SET is_active = 1 WHERE id = :id");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->rowCount();
    }

    public function deactivate(int $id)
    {
        $db = $this->db();
        $stmt = $db->prepare("UPDATE scholarships SET is_active = 0 WHERE id = :id");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->rowCount();
    }

    public function getAllActiveForRenewal()
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT name, description, details, amount, sponsor, type, is_renewable, is_exclusive, is_active, offer_type, display_image_path, campus_id FROM scholarships WHERE is_active = 1 AND is_renewable = 1");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchObject();
    }


    public function reCreateRenewalAndActive()
    {
        $db = $this->db();
        $stmt = $db->prepare("  INSERT INTO scholarships 
                                    (name, description, details, amount, sponsor, type, is_renewable, is_exclusive, is_active, offer_type, display_image_path, campus_id, semester_id)
                                SELECT 
                                    name, description, details, amount, sponsor, type, is_renewable, is_exclusive, is_active, offer_type, display_image_path, campus_id, (SELECT id FROM semesters WHERE is_active = 1 LIMIT 1)
                                FROM scholarships
                                WHERE is_active = 1 AND is_renewable = 1");
        $stmt->execute();
        return $db->lastInsertId();
    }
}
