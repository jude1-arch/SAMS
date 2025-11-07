<?php

namespace Core\Repositories;

use Core\Database;
use PDO;

class ArchivedRepo extends Database
{
    public function getAllArchivedApplications(array $request)
    {
        $columns = [
            0 => 'a.student_id_no',
            1 => 'a.student_first_name',
            2 => 'a.student_middle_name',
            3 => 'a.student_last_name',
            4 => 'a.student_year_level',
            5 => 'c.name',
            6 => 'a.student_department',
            7 => 'a.student_program',
            8 => 'a.is_renewal',
            9 => 'b.name',
            10 => 'a.id',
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
                        a.student_id_no,
                        a.student_first_name,
                        a.student_middle_name,
                        a.student_last_name,
                        a.student_year_level,
                        c.name campus,
                        a.student_department,
                        a.student_program,
                        a.status,
                        IF(a.is_renewal = 1, 'Renewal', 'New Application') application_type,
                        b.name scholarship
                    FROM applications a
                    JOIN scholarships b ON b.id = a.scholarship_id
                    JOIN campuses c ON c.id = b.campus_id
                    WHERE 1=1 AND a.archived_at IS NOT NULL AND a.status = 'Pending'
                SQL;
        $countSql = <<<SQL
                    SELECT
                        COUNT(*) 
                    FROM applications a
                    JOIN scholarships b ON b.id = a.scholarship_id
                    JOIN campuses c ON c.id = b.campus_id
                    WHERE 1=1 AND a.archived_at IS NOT NULL AND a.status = 'Pending'
                SQL;
        $operatorMap = [
            'text' => ['contains' => 'LIKE', 'notContains' => 'NOT LIKE', 'equal' => '=', 'notEqual' => '!=', 'starts' => 'LIKE', 'ends' => 'LIKE', 'empty' => 'EMPTY', 'notEmpty' => 'NOT_EMPTY'],
            'num' => ['equal' => '=', 'notEqual' => '!=', 'greater' => '>', 'greaterOrEqual' => '>=', 'less' => '<', 'lessOrEqual' => '<=', 'empty' => 'EMPTY', 'notEmpty' => 'NOT_EMPTY'],
            'date' => ['equal' => '=', 'notEqual' => '!=', 'greater' => '>', 'less' => '<', 'empty' => 'EMPTY', 'notEmpty' => 'NOT_EMPTY']
        ];

        $params = [];
        $countParams = [];

        if (isset($request['campus_id']) && is_numeric($request['campus_id'])) {
            $sql .= " AND b.campus_id = ?";
            $countSql .= " AND b.campus_id = ?";
            $params[] = (int)$request['campus_id'];
            $countParams[] = (int)$request['campus_id'];
        }

        if ($search !== '') {
            $sql .= " AND (a.id_number LIKE ? OR a.first_name LIKE ? OR a.middle_name LIKE ? OR a.last_name LIKE ?)";
            $countSql .= " AND (a.id_number LIKE ? OR a.first_name LIKE ? OR a.middle_name LIKE ? OR a.last_name LIKE ?)";
            $searchParam = "%$search%";
            for ($i = 0; $i < 4; $i++) {
                $params[] = $searchParam;
                $countParams[] = $searchParam;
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

        $sql .= <<<SQL
            ORDER BY $sortColumn $sortOrder
            LIMIT ? OFFSET ?
        SQL;

        $params[] = $limit;
        $params[] = $offset;

        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $data = $stmt->fetchAll();
        $countStmt = $db->prepare($countSql);
        $countStmt->execute($countParams);
        $total = $countStmt->fetchColumn();
        $filtered = $total;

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

    public function getAllArchivedBeneficiaries(array $request)
    {
        $columns = [
            0 => 'a.student_id_no',
            1 => 'a.student_first_name',
            2 => 'a.student_middle_name',
            3 => 'a.student_last_name',
            4 => 'a.student_year_level',
            5 => 'c.name',
            6 => 'a.student_department',
            7 => 'a.student_program',
            8 => 'a.is_renewal',
            9 => 'b.name',
            10 => 'a.id',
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
                        a.student_id_no,
                        a.student_first_name,
                        a.student_middle_name,
                        a.student_last_name,
                        a.student_year_level,
                        c.name campus,
                        a.student_department,
                        a.student_program,
                        a.status,
                        IF(a.is_renewal = 1, 'Renewal', 'New Application') application_type,
                        b.name scholarship
                    FROM applications a
                    JOIN scholarships b ON b.id = a.scholarship_id
                    JOIN campuses c ON c.id = b.campus_id
                    WHERE 1=1 AND a.archived_at IS NOT NULL AND a.status = 'Approved'
                SQL;
        $countSql = <<<SQL
                    SELECT
                        COUNT(*) 
                    FROM applications a
                    JOIN scholarships b ON b.id = a.scholarship_id
                    JOIN campuses c ON c.id = b.campus_id
                    WHERE 1=1 AND a.archived_at IS NOT NULL AND a.status = 'Approved'
                SQL;
        $operatorMap = [
            'text' => ['contains' => 'LIKE', 'notContains' => 'NOT LIKE', 'equal' => '=', 'notEqual' => '!=', 'starts' => 'LIKE', 'ends' => 'LIKE', 'empty' => 'EMPTY', 'notEmpty' => 'NOT_EMPTY'],
            'num' => ['equal' => '=', 'notEqual' => '!=', 'greater' => '>', 'greaterOrEqual' => '>=', 'less' => '<', 'lessOrEqual' => '<=', 'empty' => 'EMPTY', 'notEmpty' => 'NOT_EMPTY'],
            'date' => ['equal' => '=', 'notEqual' => '!=', 'greater' => '>', 'less' => '<', 'empty' => 'EMPTY', 'notEmpty' => 'NOT_EMPTY']
        ];

        $params = [];
        $countParams = [];

        if (isset($request['campus_id']) && is_numeric($request['campus_id'])) {
            $sql .= " AND b.campus_id = ?";
            $countSql .= " AND b.campus_id = ?";
            $params[] = (int)$request['campus_id'];
            $countParams[] = (int)$request['campus_id'];
        }

        if ($search !== '') {
            $sql .= " AND (a.id_number LIKE ? OR a.first_name LIKE ? OR a.middle_name LIKE ? OR a.last_name LIKE ?)";
            $countSql .= " AND (a.id_number LIKE ? OR a.first_name LIKE ? OR a.middle_name LIKE ? OR a.last_name LIKE ?)";
            $searchParam = "%$search%";
            for ($i = 0; $i < 4; $i++) {
                $params[] = $searchParam;
                $countParams[] = $searchParam;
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

        $sql .= <<<SQL
            ORDER BY $sortColumn $sortOrder
            LIMIT ? OFFSET ?
        SQL;

        $params[] = $limit;
        $params[] = $offset;

        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $data = $stmt->fetchAll();
        $countStmt = $db->prepare($countSql);
        $countStmt->execute($countParams);
        $total = $countStmt->fetchColumn();
        $filtered = $total;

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

    public function getAllArchivedStudents(array $request)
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
WHERE 1=1 AND a.archived_at IS NOT NULL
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
                    JOIN religions j ON j.id = a.religion_id WHERE 1=1 AND a.archived_at IS NOT NULL";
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

        $total = $db->query("SELECT COUNT(*) FROM students_masterlist WHERE archived_at IS NOT NULL")->fetchColumn();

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

    public function restoreArchivedBeneficiary(int $id): bool
    {
        $db = $this->db();
        $sql = "UPDATE applications SET archived_at = NULL WHERE id = ? AND archived_at IS NOT NULL";
        $stmt = $db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->rowCount() > 0;
    }

    public function restoreArchivedStudent(int $id): bool
    {
        $db = $this->db();
        $sql = "UPDATE students_masterlist SET archived_at = NULL WHERE id = ? AND archived_at IS NOT NULL";
        $stmt = $db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->rowCount() > 0;
    }
}
