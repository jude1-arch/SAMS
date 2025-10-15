<?php

namespace Core\Repositories;

use Core\Database;
use PDO;

class StudentRepo extends Database
{
    public function findOneById(int $id)
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT * FROM students_masterlist WHERE id = :id");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function getEmailByUserId(int $userId)
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT
                                a.email
                            FROM students_masterlist a
                            JOIN users b ON b.student_id = a.id
                            WHERE b.id = :userId");
        $stmt->bindParam(":userId", $userId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchColumn();
    }

    public function getEmailByUserStudentId(string $studentIdNo)
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT
                                a.email
                            FROM students_masterlist a
                            JOIN users b ON b.student_id = a.id
                            WHERE a.id_number = :studentIdNo");
        $stmt->bindValue(":studentIdNo", $studentIdNo);
        $stmt->execute();
        return $stmt->fetchColumn();
    }

    public function getUserIdByStudentId(string $studentIdNo)
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT
                                b.id
                             FROM students_masterlist a
                             JOIN users b ON b.student_id = a.id
                             WHERE a.id_number = :studentIdNo");
        $stmt->bindParam(":studentIdNo", $studentIdNo, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchColumn();
    }

    public function findProfileByUsername(string $username)
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT
                                a.id,
                                a.id_number,
                                a.first_name,
                                a.middle_name,
                                a.last_name,
                                a.suffix,
                                a.sex,
                                a.birthdate,
                                a.age,
                                a.year_level,
                                a.email,
                                a.contact_number,
                                a.citizenship,
                                a.address,
                                a.civil_status_id,
                                a.campus_id,
                                a.department_id,
                                a.program_id,
                                a.sibling_order_id,
                                a.indigenous_affiliation_id,
                                a.parents_monthly_income_id,
                                a.religion_id,
                                c.name civil_status,
                                d.name campus,
                                e.description department,
                                f.description program,
                                g.name sibling_order,
                                h.name indigenous_affiliation,
                                i.`range` parents_monthly_income,
                                j.name religion
                            FROM students_masterlist a
                            JOIN users b ON b.student_id = a.id
                            JOIN civil_statuses c ON c.id = a.civil_status_id
                            JOIN campuses d ON d.id = a.campus_id
                            JOIN departments e ON e.id = a.department_id
                            JOIN programs f ON f.id = a.program_id
                            JOIN sibling_orders g ON g.id = a.sibling_order_id
                            JOIN indigenous_affiliations h ON h.id = a.indigenous_affiliation_id
                            JOIN parents_monthly_incomes i ON i.id = a.parents_monthly_income_id
                            JOIN religions j ON j.id = a.religion_id
                            WHERE b.username = :username");
        $stmt->bindParam(":username", $username, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function existsByUniqueFields($studentIdNo, $firstName, $lastName)
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT
                                COUNT(a.id)
                            FROM students_masterlist a
                            WHERE a.id_number = :studentIdNo AND
                            a.first_name = :firstName AND
                            a.last_name = :lastName");
        $stmt->bindValue(":studentIdNo", $studentIdNo);
        $stmt->bindValue(":firstName", $firstName);
        $stmt->bindValue(":lastName", $lastName);
        $stmt->execute();
        return $stmt->fetchColumn() > 0;
    }

    public function hasAccount($studentIdNo)
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT
                                COUNT(a.id)
                            FROM students_masterlist a
                            JOIN users b ON b.student_id = a.id
                            WHERE a.id_number = :studentIdNo");
        $stmt->bindValue(":studentIdNo", $studentIdNo);
        $stmt->execute();
        return $stmt->fetchColumn() > 0;
    }

    public function findProfileByStudentId($studentIdNo)
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT
                                id,
                                first_name,
                                middle_name,
                                last_name,
                                email,
                                campus_id
                            FROM students_masterlist
                            WHERE id_number = :studentIdNo");
        $stmt->bindValue(":studentIdNo", $studentIdNo);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function getAllServerSide(array $request)
    {
        $columns = [
            0 => 'a.id_number',
            1 => 'a.first_name',
            2 => 'a.middle_name',
            3 => 'a.last_name',
            4 => 'a.year_level',
            5 => 'd.name',
            6 => 'e.code',
            7 => 'f.code',
            8 => 'a.has_account',
            9 => 'a.is_active',
            10 => '',
            11 => 'a.id',
        ];
        $limit = (int)($request['length'] ?? 10);
        $offset = (int)($request['start'] ?? 0);
        $search = $request['search'] ?? '';
        $orderColumnIndex = (int)($request['order'][0]['column'] ?? 1);
        $sortColumn = $columns[$orderColumnIndex] ?? 'a.id';
        $sortOrder = strtolower($request['order'][0]['dir'] ?? 'asc') === 'desc' ? 'DESC' : 'ASC';
        if (!in_array($sortColumn, ['a.id_number', 'a.first_name', 'a.middle_name', 'a.last_name'])) $sortColumn = 'a.id';

        $db = $this->db();

        $sql = <<<SQL
SELECT
        a.id,
        a.id_number,
        a.first_name,
        a.middle_name,
        a.last_name,
        a.year_level,
        d.name campus,
        e.code department,
        f.code program,
        CASE WHEN b.id IS NOT NULL THEN 'Yes' ELSE 'No' END has_account,
        a.is_active
FROM
    students_masterlist a
LEFT JOIN users b ON b.student_id = a.id
JOIN civil_statuses c ON c.id = a.civil_status_id
JOIN campuses d ON d.id = a.campus_id
JOIN departments e ON e.id = a.department_id
JOIN programs f ON f.id = a.program_id
JOIN sibling_orders g ON g.id = a.sibling_order_id
JOIN indigenous_affiliations h ON h.id = a.indigenous_affiliation_id
JOIN parents_monthly_incomes i ON i.id = a.parents_monthly_income_id
JOIN religions j ON j.id = a.religion_id
WHERE 1=1
SQL;
        $countSql = "SELECT COUNT(a.id) FROM students_masterlist a
                    LEFT JOIN users b ON b.student_id = a.id
                    JOIN civil_statuses c ON c.id = a.civil_status_id
                    JOIN campuses d ON d.id = a.campus_id
                    JOIN departments e ON e.id = a.department_id
                    JOIN programs f ON f.id = a.program_id
                    JOIN sibling_orders g ON g.id = a.sibling_order_id
                    JOIN indigenous_affiliations h ON h.id = a.indigenous_affiliation_id
                    JOIN parents_monthly_incomes i ON i.id = a.parents_monthly_income_id
                    JOIN religions j ON j.id = a.religion_id WHERE 1=1";
        $operatorMap = [
            'text' => ['contains' => 'LIKE', 'notContains' => 'NOT LIKE', 'equal' => '=', 'notEqual' => '!=', 'starts' => 'LIKE', 'ends' => 'LIKE', 'empty' => 'EMPTY', 'notEmpty' => 'NOT_EMPTY'],
            'num' => ['equal' => '=', 'notEqual' => '!=', 'greater' => '>', 'greaterOrEqual' => '>=', 'less' => '<', 'lessOrEqual' => '<=', 'empty' => 'EMPTY', 'notEmpty' => 'NOT_EMPTY'],
            'date' => ['equal' => '=', 'notEqual' => '!=', 'greater' => '>', 'less' => '<', 'empty' => 'EMPTY', 'notEmpty' => 'NOT_EMPTY']
        ];

        $params = [];
        $countParams = [];

        if (isset($request['campus_id']) && is_numeric($request['campus_id'])) {
            $sql .= " AND a.campus_id = ?";
            $countSql .= " AND a.campus_id = ?";
            $params[] = (int)$request['campus_id'];
            $countParams[] = (int)$request['campus_id'];
        }

        if ($search !== '') {
            $sql .= " AND (a.id_number LIKE ? OR a.first_name LIKE ? OR a.middle_name LIKE ? OR a.last_name LIKE ?)";
            $countSql .= " AND (a.id_number LIKE ? OR a.first_name LIKE ? OR a.middle_name LIKE ? OR a.last_name LIKE ?)";
            for ($i = 0; $i < 4; $i++) {
                $params[] = "%$search%";
                $countParams[] = "%$search%";
            }
        }
        if (!empty($request['columns'])) {
            foreach ($request['columns'] as $i => $col) {
                $colName = $columns[$i] ?? null;
                // if ($colName === 'a.has_account') {
                //     if (isset($col['columnControl']['search']['value']) && $col['columnControl']['search']['value'] === '0') {
                //         $sql .= " AND (b.id IS NULL)";
                //         $countSql .= " AND (b.id IS NULL)";
                //     } elseif (isset($col['columnControl']['search']['value']) && $col['columnControl']['search']['value'] === '1') {
                //         $sql .= " AND (b.id IS NOT NULL)";
                //         $countSql .= " AND (b.id IS NOT NULL)";
                //     }
                //     continue;
                // }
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

        $sql .= <<<SQL
 GROUP BY a.id, b.id, c.name, d.name, e.description, f.description, g.name, h.name, i.`range`, j.name
 ORDER BY $sortColumn $sortOrder 
 LIMIT ? OFFSET ?
SQL;

        $params[] = $limit;
        $params[] = $offset;

        $stmt = $db->prepare($sql);
        foreach ($params as $k => $v) $stmt->bindValue($k + 1, $v, is_numeric($v) ? PDO::PARAM_INT : PDO::PARAM_STR);
        $stmt->execute();
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $stmtFiltered = $db->prepare($countSql);
        foreach ($countParams as $k => $v) $stmtFiltered->bindValue($k + 1, $v, is_numeric($v) ? PDO::PARAM_INT : PDO::PARAM_STR);
        $stmtFiltered->execute();
        $filtered = $stmtFiltered->fetchColumn();

        $total = $db->query("SELECT COUNT(*) FROM students_masterlist")->fetchColumn();

        return [
            "draw" => (int)($request['draw'] ?? 0),
            "recordsTotal" => (int)$total,
            "recordsFiltered" => (int)$filtered,
            "data" => $data,
            "columnControl" => [
                5 => array_map(fn($campus) => ["label" => $campus->name, "value" => $campus->name], (new CampusRepo())->getIdNamesForSelect()),
                6 => array_map(fn($dept) => ["label" => $dept->code, "value" => $dept->code], (new DepartmentRepo())->getCodesForSelect()),
                7 => array_map(fn($prog) => ["label" => $prog->code, "value" => $prog->code], (new ProgramRepo())->getCodesForSelect()),
            ]
        ];
    }

    public function createUser(array $data)
    {
        $db = $this->db();
        $stmt = $db->prepare("INSERT INTO users (username, password, is_active, email_verified_at, student_id, role_id, campus_id)
                              VALUES (:username, :password, :is_active, :email_verified_at, :student_id, :role_id, :campus_id)");
        $stmt->execute([
            ":username" => $data['username'],
            ":password" => $data['password'],
            ":is_active" => 1,
            ":email_verified_at" => $data['email_verified_at'],
            ":student_id" => $data['student_id'],
            ":role_id" => 4,
            ":campus_id" => $data['campus_id'],
        ]);
        return $db->lastInsertId();
    }
}
