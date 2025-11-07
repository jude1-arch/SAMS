<?php

namespace Core\Repositories;

use Core\Database;
use PDO;

class UserRepo extends Database
{
    public function findOneByUsername(string $username)
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT
                                a.*,
                                b.name as role,
                                c.name as campus
                            FROM users a
                            JOIN roles b ON b.id = a.role_id
                            LEFT JOIN students_masterlist d ON d.id = a.student_id
                            LEFT JOIN campuses c ON c.id = a.campus_id
                            WHERE a.username = :username AND d.archived_at IS NULL");
        $stmt->bindParam(":username", $username, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function existsByUsername(string $username)
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT
                                COUNT(*) as count
                            FROM users
                            WHERE username = :username");
        $stmt->bindParam(":username", $username, PDO::PARAM_STR);
        $stmt->execute();
        $result = $stmt->fetch();
        return $result && $result->count > 0;
    }

    public function existsByUsernameExclUserId(string $username, int $userId)
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT
                                COUNT(*) as count
                            FROM users
                            WHERE username = :username AND id != :userId");
        $stmt->bindParam(":username", $username, PDO::PARAM_STR);
        $stmt->bindParam(":userId", $userId, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch();
        return $result && $result->count > 0;
    }

    public function getUserIdByCampusIdAndRole(int $campusId, string $roleName)
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT
                                a.id
                            FROM users a
                            JOIN roles b ON b.id = a.role_id
                            WHERE
                                a.campus_id = :campusId AND
                                b.name = :roleName");
        $stmt->bindValue(":campusId", $campusId,);
        $stmt->bindValue(":roleName", $roleName,);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getUserIdByRoleName(string $roleName)
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT
                                a.id
                            FROM users a
                            JOIN roles b ON b.id = a.role_id
                            WHERE
                                b.name = :roleName");
        $stmt->bindValue(":roleName", $roleName,);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findAllCampusAdmins(array $request)
    {
        $columns = [
            0 => 'a.username',
            1 => 'b.first_name',
            2 => 'b.middle_name',
            3 => 'b.last_name',
            4 => 'c.id',
            5 => 'a.is_active',
            6 => 'a.id'
        ];

        $limit = (int)($request['length'] ?? 10);
        $offset = (int)($request['start'] ?? 0);
        $search = $request['search'] ?? '';
        $orderColumnIndex = (int)($request['order'][0]['column'] ?? 1);
        $sortColumn = $columns[$orderColumnIndex] ?? 'a.id';
        $sortOrder = strtolower($request['order'][0]['dir'] ?? 'asc') === 'desc' ? 'DESC' : 'ASC';
        if (!in_array($sortColumn, ['a.username', 'b.first_name', 'b.middle_name', 'b.last_name', 'c.name as campus'])) $sortColumn = 'a.id';

        $db = $this->db();

        $sql = <<<SQL
SELECT
    a.id,
    a.username,
    b.first_name,
    b.middle_name,
    b.last_name,
    c.name as campus,
    a.is_active
FROM users a
JOIN admin_profile b ON b.user_id = a.id
JOIN campuses c ON c.id = a.campus_id
JOIN roles d ON d.id = a.role_id AND d.id = 3
WHERE 1=1
SQL;

        $countSql = <<<SQL
SELECT
    COUNT(*)
FROM users a
JOIN admin_profile b ON b.user_id = a.id
JOIN campuses c ON c.id = a.campus_id
JOIN roles d ON d.id = a.role_id AND d.id = 3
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
            $sql .= " AND (a.username LIKE ? OR b.first_name LIKE ? OR b.middle_name LIKE ? OR b.last_name LIKE ? OR c.name LIKE ?)";
            $countSql .= " AND (a.username LIKE ? OR b.first_name LIKE ? OR b.middle_name LIKE ? OR b.last_name LIKE ? OR c.name LIKE ?)";
            for ($i = 0; $i < 5; $i++) {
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
 GROUP BY a.id, a.username, b.first_name, b.middle_name, b.last_name, c.name, a.is_active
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

        $total = $db->query("SELECT COUNT(*) FROM users WHERE role_id = 3")->fetchColumn();

        return [
            "draw" => (int)($request['draw'] ?? 0),
            "recordsTotal" => (int)$total,
            "recordsFiltered" => (int)$filtered,
            "data" => $data,
            "columnControl" => [
                4 => array_map(fn($campus) => ["label" => $campus->name, "value" => $campus->id], (new CampusRepo())->getIdNamesForSelect()),
            ]
        ];
    }

    public function updateByUserId(array $data, int $userId)
    {
        $db = $this->db();
        $stmt = $db->prepare("UPDATE users SET
            username = :username,
            campus_id = :campus_id
            WHERE id = :user_id");
        $stmt->bindParam(":username", $data['username'], PDO::PARAM_STR);
        $stmt->bindParam(":campus_id", $data['campusId'], PDO::PARAM_INT);
        $stmt->bindParam(":user_id", $userId, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function deleteByUserId(int $userId)
    {
        $db = $this->db();
        $stmt = $db->prepare("DELETE FROM users WHERE id = :user_id");
        $stmt->bindParam(":user_id", $userId, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function deactivateByUserId(int $userId)
    {
        $db = $this->db();
        $stmt = $db->prepare("UPDATE users SET is_active = 0 WHERE id = :user_id");
        $stmt->bindParam(":user_id", $userId, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function activateByUserId(int $userId)
    {
        $db = $this->db();
        $stmt = $db->prepare("UPDATE users SET is_active = 1 WHERE id = :user_id");
        $stmt->bindParam(":user_id", $userId, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function updatePasswordByUserId(int $userId, string $hashedPassword)
    {
        $db = $this->db();
        $stmt = $db->prepare("UPDATE users SET password = :password WHERE id = :user_id");
        $stmt->bindParam(":password", $hashedPassword, PDO::PARAM_STR);
        $stmt->bindParam(":user_id", $userId, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function storeRememberToken(int $userId, string $token, string $expiresAt)
    {
        $db = $this->db();
        $stmt = $db->prepare("UPDATE users SET remember_token = :token, remember_token_expires_at = :expires_at WHERE id = :user_id");
        $stmt->bindParam(":token", $token, PDO::PARAM_STR);
        $stmt->bindParam(":expires_at", $expiresAt, PDO::PARAM_STR);
        $stmt->bindParam(":user_id", $userId, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function findByRememberToken(string $token)
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT
                                a.*,
                                b.name as role,
                                c.name as campus
                            FROM users a
                            JOIN roles b ON b.id = a.role_id
                            LEFT JOIN students_masterlist d ON d.id = a.student_id
                            LEFT JOIN campuses c ON c.id = a.campus_id
                            WHERE a.remember_token = :token 
                            AND a.remember_token_expires_at > NOW()
                            AND a.is_active = 1
                            AND (d.archived_at IS NULL OR d.archived_at IS NULL)");
        $stmt->bindParam(":token", $token, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function clearRememberToken(int $userId)
    {
        $db = $this->db();
        $stmt = $db->prepare("UPDATE users SET remember_token = NULL, remember_token_expires_at = NULL WHERE id = :user_id");
        $stmt->bindParam(":user_id", $userId, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function clearRememberTokenByToken(string $token)
    {
        $db = $this->db();
        $stmt = $db->prepare("UPDATE users SET remember_token = NULL, remember_token_expires_at = NULL WHERE remember_token = :token");
        $stmt->bindParam(":token", $token, PDO::PARAM_STR);
        return $stmt->execute();
    }

    public function cleanupExpiredRememberTokens()
    {
        $db = $this->db();
        $stmt = $db->prepare("UPDATE users SET remember_token = NULL, remember_token_expires_at = NULL WHERE remember_token_expires_at < NOW()");
        return $stmt->execute();
    }
}
