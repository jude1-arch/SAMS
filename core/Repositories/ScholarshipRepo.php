<?php

namespace Core\Repositories;

use Core\Database;
use Exception;
use PDO;

class ScholarshipRepo extends Database
{
    public function __construct() {}

    public function findAll(array $request, string $semester = 'current', $campusId = null)
    {
        $columns = [
            0 => 'a.type',
            1 => 'a.name',
            2 => null,
            3 => 'a.deadline',
            4 => 'a.amount',
            5 => 'a.sponsor',
            6 => 'a.offer_type',
            7 => 'a.is_active',
            8 => 'b.name'
        ];

        $limit = (int)($request['length'] ?? 10);
        $offset = (int)($request['start'] ?? 0);
        $search = $request['search']['value'] ?? '';
        $orderColumnIndex = (int)($request['order'][0]['column'] ?? 1);
        $sortColumn = $columns[$orderColumnIndex] ?? 'a.id';
        $sortOrder = strtolower($request['order'][0]['dir'] ?? 'asc') === 'desc' ? 'DESC' : 'ASC';
        if (!in_array($sortColumn, ['a.name', 'a.deadline', 'a.amount', 'a.sponsor', 'a.type', 'a.offer_type', 'a.is_active', 'a.id'])) $sortColumn = 'a.id';

        $db = $this->db();

        $sql = <<<SQL
SELECT 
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
    b.name AS campus,
    CONCAT(c.semester,' sem, ',c.start_year,'-',c.end_year) AS schoolYear,
    GROUP_CONCAT(e.name SEPARATOR '|') AS requirements
FROM scholarships a
JOIN campuses b ON b.id = a.campus_id
JOIN semesters c ON c.id = a.semester_id
LEFT JOIN scholarship_requirements d ON d.scholarship_id = a.id
LEFT JOIN requirement_types e ON e.id = d.requirement_type_id
WHERE 1=1
SQL;

        $countSql = <<<SQL
SELECT COUNT(DISTINCT a.id)
FROM scholarships a
JOIN campuses b ON b.id = a.campus_id
JOIN semesters c ON c.id = a.semester_id
LEFT JOIN scholarship_requirements d ON d.scholarship_id = a.id
LEFT JOIN requirement_types e ON e.id = d.requirement_type_id
WHERE 1=1
SQL;

        $operatorMap = [
            'text' => ['contains' => 'LIKE', 'notContains' => 'NOT LIKE', 'equal' => '=', 'notEqual' => '!=', 'starts' => 'LIKE', 'ends' => 'LIKE', 'empty' => 'EMPTY', 'notEmpty' => 'NOT_EMPTY'],
            'num' => ['equal' => '=', 'notEqual' => '!=', 'greater' => '>', 'greaterOrEqual' => '>=', 'less' => '<', 'lessOrEqual' => '<=', 'empty' => 'EMPTY', 'notEmpty' => 'NOT_EMPTY'],
            'date' => ['equal' => '=', 'notEqual' => '!=', 'greater' => '>', 'less' => '<', 'empty' => 'EMPTY', 'notEmpty' => 'NOT_EMPTY']
        ];

        $params = [];
        $countParams = [];

        if ($search !== '') {
            $sql .= " AND (a.name LIKE ? OR a.details LIKE ? OR a.sponsor LIKE ? OR b.name LIKE ?)";
            $countSql .= " AND (a.name LIKE ? OR a.details LIKE ? OR a.sponsor LIKE ? OR b.name LIKE ?)";
            for ($i = 0; $i < 4; $i++) {
                $params[] = "%$search%";
                $countParams[] = "%$search%";
            }
        }

        if (!empty($request['columns'])) {
            foreach ($request['columns'] as $i => $col) {
                $colName = $columns[$i] ?? null;
                if (!$colName) continue;

                if (!empty($col['columnControl']['list'])) {
                    $values = $col['columnControl']['list'];
                    if (count($values) > 0) {
                        $placeholders = implode(',', array_fill(0, count($values), '?'));
                        $sql .= " AND $colName IN ($placeholders)";
                        $countSql .= " AND $colName IN ($placeholders)";
                        foreach ($values as $v) {
                            $params[] = $v;
                            $countParams[] = $v;
                        }
                    }
                    continue;
                }

                $filter = $col['columnControl']['search']['value'] ?? null;
                $logic = $col['columnControl']['search']['logic'] ?? 'contains';
                $type = $col['columnControl']['search']['type'] ?? 'text';
                if ($filter === null || $filter === '') continue;

                $op = $operatorMap[$type][$logic] ?? 'LIKE';

                if ($op === 'EMPTY') {
                    $sql .= " AND ($colName IS NULL OR $colName = '')";
                    $countSql .= " AND ($colName IS NULL OR $colName = '')";
                } elseif ($op === 'NOT_EMPTY') {
                    $sql .= " AND ($colName IS NOT NULL AND $colName != '')";
                    $countSql .= " AND ($colName IS NOT NULL AND $colName != '')";
                } else {
                    $value = $filter;
                    if ($type === 'text') {
                        if ($logic === 'contains' || $logic === 'notContains') $value = "%$filter%";
                        elseif ($logic === 'starts') $value = "$filter%";
                        elseif ($logic === 'ends') $value = "%$filter";
                    }
                    if ($type === 'date') $value = date('Y-m-d', strtotime($filter));

                    $sql .= " AND $colName $op ?";
                    $countSql .= " AND $colName $op ?";
                    $params[] = $value;
                    $countParams[] = $value;
                }
            }
        }
        if ($semester === 'current') {
            $sql .= " AND c.is_active = 1";
            $countSql .= " AND c.is_active = 1";
        } elseif ($semester === 'previous') {
            $sql .= " AND c.is_active = 0";
            $countSql .= " AND c.is_active = 0";
        }

        if ($campusId !== null) {
            $sql .= " AND a.campus_id = ?";
            $countSql .= " AND a.campus_id = ?";
            $params[] = $campusId;
            $countParams[] = $campusId;
        }

        $sql .= <<<SQL
 GROUP BY a.id, b.name, c.semester, c.start_year, c.end_year
 ORDER BY $sortColumn $sortOrder
 LIMIT ? OFFSET ?
SQL;

        $params[] = $limit;
        $params[] = $offset;

        $stmt = $db->prepare($sql);
        foreach ($params as $k => $v) $stmt->bindValue($k + 1, $v, is_numeric($v) ? PDO::PARAM_INT : PDO::PARAM_STR);
        $stmt->execute();
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($data as &$row) {
            $row['deadline'] = ($row['deadline'] !== null) ? date('F d, Y', strtotime($row['deadline'])) : null;
            $row['amount'] = number_format($row['amount'], 2);
        }

        $stmtFiltered = $db->prepare($countSql);
        foreach ($countParams as $k => $v) $stmtFiltered->bindValue($k + 1, $v, is_numeric($v) ? PDO::PARAM_INT : PDO::PARAM_STR);
        $stmtFiltered->execute();
        $filtered = $stmtFiltered->fetchColumn();
        $campusFilter = "";
        if ($campusId !== null) {
            $campusFilter = " AND campus_id = " . intval($campusId);
        }

        if ($semester === 'current') {
            $total = $db->query("SELECT COUNT(*) FROM scholarships JOIN semesters ON semesters.id = scholarships.semester_id WHERE semesters.is_active = 1 $campusFilter")->fetchColumn();
        } else {
            $total = $db->query("SELECT COUNT(*) FROM scholarships JOIN semesters ON semesters.id = scholarships.semester_id WHERE semesters.is_active = 0 $campusFilter")->fetchColumn();
        }

        return [
            "draw" => (int)($request['draw'] ?? 0),
            "recordsTotal" => (int)$total,
            "recordsFiltered" => (int)$filtered,
            "data" => $data,
            "columnControl" => [
                8 => array_map(fn($name) => ["label" => $name, "value" => $name], (new CampusRepo())->getNamesForSelect()),
            ]
        ];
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
                deadline IS NOT NULL AND
                semester_id = (SELECT id FROM semesters WHERE is_active = 1 LIMIT 1) AND
                id NOT IN (SELECT current_id FROM previous_scholarship_ids WHERE application_id IN (SELECT id FROM applications WHERE student_id_no = :studentIdNum)) AND
                id NOT IN (SELECT scholarship_id FROM applications WHERE student_id_no = :studentIdNo)
                ORDER BY created_at DESC";
        $db = $this->db();
        $stmt = $db->prepare($sql);
        $stmt->bindValue(":campusId", $campusId, PDO::PARAM_INT);
        $stmt->bindValue(":studentIdNum", $studentIdNo, PDO::PARAM_STR);
        $stmt->bindValue(":studentIdNo", $studentIdNo, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function studentVFindOneById(int $id, bool $isActive = false)
    {
        $active = $isActive ? "" : "AND a.is_active = 1";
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
                WHERE a.id = :id $active
                GROUP BY a.id";
        $db = $this->db();
        $stmt = $db->prepare($sql);
        $stmt->bindValue(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function studentNewVFindOneById(int $id)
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
        $stmt = $db->prepare("SELECT COUNT(id) FROM scholarships WHERE name = :name AND type = :type AND offer_type = :offerType AND id != :id AND campus_id = :campusId AND is_active = 1");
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
        try {
            $db->beginTransaction();

            $selectStmt = $db->prepare("SELECT id, name, description, details, amount, sponsor, type, is_renewable, is_exclusive, is_active, offer_type, display_image_path, campus_id, previous_ids FROM scholarships WHERE is_active = 1 AND is_renewable = 1");
            $selectStmt->execute();
            $scholarships = $selectStmt->fetchAll(PDO::FETCH_ASSOC);

            $newScholarshipIds = [];

            $deactivateStmt = $db->prepare("UPDATE scholarships SET is_active = 0 WHERE is_active = 1");
            $deactivateStmt->execute();
            foreach ($scholarships as $scholarship) {
                $insertStmt = $db->prepare("INSERT INTO scholarships 
                                            (name, description, details, amount, sponsor, type, is_renewable, is_exclusive, is_active, offer_type, display_image_path, campus_id, semester_id)
                                            VALUES 
                                            (:name, :description, :details, :amount, :sponsor, :type, :is_renewable, :is_exclusive, :is_active, :offer_type, :display_image_path, :campus_id, (SELECT id FROM semesters WHERE is_active = 1 LIMIT 1))");

                $insertStmt->bindParam(':name', $scholarship['name']);
                $insertStmt->bindParam(':description', $scholarship['description']);
                $insertStmt->bindParam(':details', $scholarship['details']);
                $insertStmt->bindParam(':amount', $scholarship['amount']);
                $insertStmt->bindParam(':sponsor', $scholarship['sponsor']);
                $insertStmt->bindParam(':type', $scholarship['type']);
                $insertStmt->bindParam(':is_renewable', $scholarship['is_renewable']);
                $insertStmt->bindParam(':is_exclusive', $scholarship['is_exclusive']);
                $insertStmt->bindParam(':is_active', $scholarship['is_active']);
                $insertStmt->bindParam(':offer_type', $scholarship['offer_type']);
                $insertStmt->bindParam(':display_image_path', $scholarship['display_image_path']);
                $insertStmt->bindParam(':campus_id', $scholarship['campus_id']);
                $insertStmt->execute();

                $newScholarshipId = $db->lastInsertId();
                $insertPrevIdStmt = $db->prepare("INSERT INTO previous_scholarship_ids (current_id, previous_id, application_id)
                                                    SELECT :currentId, :previousId, id FROM applications WHERE scholarship_id = :oldScholarshipId");
                $insertPrevIdStmt->bindParam(':currentId', $newScholarshipId, PDO::PARAM_INT);
                $insertPrevIdStmt->bindParam(':previousId', $scholarship['id'], PDO::PARAM_INT);
                $insertPrevIdStmt->bindParam(':oldScholarshipId', $scholarship['id'], PDO::PARAM_INT);
                $insertPrevIdStmt->execute();
                $newScholarshipIds[] = $newScholarshipId;

                $copyReqStmt = $db->prepare("INSERT INTO scholarship_requirements (is_optional, scholarship_id, requirement_type_id)
                                            SELECT is_optional, :newScholarshipId, requirement_type_id 
                                            FROM scholarship_requirements 
                                            WHERE scholarship_id = :oldScholarshipId");
                $copyReqStmt->bindParam(':newScholarshipId', $newScholarshipId, PDO::PARAM_INT);
                $copyReqStmt->bindParam(':oldScholarshipId', $scholarship['id'], PDO::PARAM_INT);
                $copyReqStmt->execute();
            }

            $db->commit();
            return $newScholarshipIds;
        } catch (Exception $e) {
            $db->rollBack();
            throw $e;
        }
    }

    public function findAllIdName()
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT id, name FROM scholarships WHERE is_active = 1 AND semester_id = (SELECT id FROM semesters WHERE is_active = 1 LIMIT 1) ORDER BY name ASC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findAllIdNameByCampusId($campusId)
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT id, name FROM scholarships WHERE is_active = 1 AND campus_id = :campusId AND semester_id = (SELECT id FROM semesters WHERE is_active = 1 LIMIT 1) ORDER BY name ASC");
        $stmt->bindParam(":campusId", $campusId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
