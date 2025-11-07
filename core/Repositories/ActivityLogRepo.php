<?php

namespace Core\Repositories;

use Core\Database;
use PDO;

class ActivityLogRepo extends Database
{
    public function __construct() {}

    public function create(array $data): int
    {
        $db = $this->db();
        $stmt = $db->prepare("INSERT INTO activity_logs 
                                (user_id, action, resource, resource_id, description, ip_address, user_agent, metadata) 
                              VALUES 
                                (:user_id, :action, :resource, :resource_id, :description, :ip_address, :user_agent, :metadata)");

        $stmt->bindParam(":user_id", $data['user_id'], PDO::PARAM_INT);
        $stmt->bindParam(":action", $data['action'], PDO::PARAM_STR);
        $stmt->bindParam(":resource", $data['resource'], PDO::PARAM_STR);
        $stmt->bindParam(":resource_id", $data['resource_id'], PDO::PARAM_INT);
        $stmt->bindParam(":description", $data['description'], PDO::PARAM_STR);
        $stmt->bindParam(":ip_address", $data['ip_address'], PDO::PARAM_STR);
        $stmt->bindParam(":user_agent", $data['user_agent'], PDO::PARAM_STR);
        $stmt->bindParam(":metadata", $data['metadata'], PDO::PARAM_STR);

        $stmt->execute();
        return (int)$db->lastInsertId();
    }

    public function getAllActivityLogs(array $request): array
    {
        $columns = [
            0 => 'al.id',
            1 => 'u.username',
            2 => 'al.action',
            3 => 'al.resource',
            4 => 'al.description',
            5 => 'al.ip_address',
            6 => 'al.created_at',
            7 => 'al.id',
        ];

        $limit = (int)($request['length'] ?? 10);
        $offset = (int)($request['start'] ?? 0);
        $search = $request['search']['value'] ?? '';
        $orderColumnIndex = (int)($request['order'][0]['column'] ?? 6);
        $sortColumn = $columns[$orderColumnIndex] ?? 'al.created_at';
        $sortOrder = strtoupper($request['order'][0]['dir'] ?? 'DESC');

        $actionFilter = $request['actionFilter'] ?? '';
        $resourceFilter = $request['resourceFilter'] ?? '';
        $userFilter = $request['userFilter'] ?? '';
        $dateFromFilter = $request['dateFromFilter'] ?? '';
        $dateToFilter = $request['dateToFilter'] ?? '';

        $whereConditions = ["1=1"];
        $params = [];

        if (!empty($search)) {
            $whereConditions[] = "(u.username LIKE :search OR al.action LIKE :search OR al.resource LIKE :search OR al.description LIKE :search OR al.ip_address LIKE :search)";
            $params[':search'] = "%{$search}%";
        }

        if (!empty($actionFilter)) {
            $whereConditions[] = "al.action = :actionFilter";
            $params[':actionFilter'] = $actionFilter;
        }

        if (!empty($resourceFilter)) {
            $whereConditions[] = "al.resource = :resourceFilter";
            $params[':resourceFilter'] = $resourceFilter;
        }

        if (!empty($userFilter)) {
            $whereConditions[] = "al.user_id = :userFilter";
            $params[':userFilter'] = $userFilter;
        }

        if (!empty($dateFromFilter)) {
            $whereConditions[] = "DATE(al.created_at) >= :dateFromFilter";
            $params[':dateFromFilter'] = $dateFromFilter;
        }

        if (!empty($dateToFilter)) {
            $whereConditions[] = "DATE(al.created_at) <= :dateToFilter";
            $params[':dateToFilter'] = $dateToFilter;
        }

        $whereClause = implode(' AND ', $whereConditions);

        $totalQuery = "SELECT COUNT(*) as total FROM activity_logs al LEFT JOIN users u ON al.user_id = u.id";
        $db = $this->db();
        $totalStmt = $db->prepare($totalQuery);
        $totalStmt->execute();
        $total = (int)$totalStmt->fetch(PDO::FETCH_ASSOC)['total'];

        $filteredQuery = "SELECT COUNT(*) as total FROM activity_logs al LEFT JOIN users u ON al.user_id = u.id WHERE {$whereClause}";
        $filteredStmt = $db->prepare($filteredQuery);
        foreach ($params as $key => $value) {
            $filteredStmt->bindValue($key, $value);
        }
        $filteredStmt->execute();
        $filtered = (int)$filteredStmt->fetch(PDO::FETCH_ASSOC)['total'];

        $dataQuery = "SELECT 
                        al.id,
                        COALESCE(u.username, 'System') as username,
                        al.action,
                        al.resource,
                        al.resource_id,
                        al.description,
                        al.ip_address,
                        al.user_agent,
                        al.metadata,
                        al.created_at
                      FROM activity_logs al 
                      LEFT JOIN users u ON al.user_id = u.id
                      WHERE {$whereClause}
                      ORDER BY {$sortColumn} {$sortOrder}
                      LIMIT {$offset}, {$limit}";

        $dataStmt = $db->prepare($dataQuery);
        foreach ($params as $key => $value) {
            $dataStmt->bindValue($key, $value);
        }
        $dataStmt->execute();
        $data = $dataStmt->fetchAll(PDO::FETCH_ASSOC);

        return [
            "draw" => (int)($request['draw'] ?? 0),
            "recordsTotal" => $total,
            "recordsFiltered" => $filtered,
            "data" => $data,
        ];
    }

    public function getUniqueActions(): array
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT DISTINCT action FROM activity_logs ORDER BY action");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public function getUniqueResources(): array
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT DISTINCT resource FROM activity_logs ORDER BY resource");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public function getUsersForFilter(): array
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT DISTINCT u.id, u.username 
                              FROM users u 
                              INNER JOIN activity_logs al ON u.id = al.user_id 
                              ORDER BY u.username");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findOneById(int $id): ?object
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT 
                                al.id,
                                al.user_id,
                                COALESCE(u.username, 'System') as username,
                                al.action,
                                al.resource,
                                al.resource_id,
                                al.description,
                                al.ip_address,
                                al.user_agent,
                                al.metadata,
                                al.created_at
                              FROM activity_logs al 
                              LEFT JOIN users u ON al.user_id = u.id
                              WHERE al.id = :id");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch() ?: null;
    }

    public function deleteOlderThan(string $date): int
    {
        $db = $this->db();
        $stmt = $db->prepare("DELETE FROM activity_logs WHERE created_at < :date");
        $stmt->bindParam(":date", $date, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->rowCount();
    }

    public function getRecentByUserId(int $userId, int $limit = 10): array
    {
        $db = $this->db();
        $stmt = $db->prepare("SELECT 
                                action,
                                resource,
                                description,
                                created_at
                              FROM activity_logs 
                              WHERE user_id = :userId 
                              ORDER BY created_at DESC 
                              LIMIT :limit");
        $stmt->bindParam(":userId", $userId, PDO::PARAM_INT);
        $stmt->bindParam(":limit", $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getActivityStats(): array
    {
        $db = $this->db();

        $totalStmt = $db->prepare("SELECT COUNT(*) as total FROM activity_logs");
        $totalStmt->execute();
        $total = $totalStmt->fetch(PDO::FETCH_ASSOC)['total'];

        $todayStmt = $db->prepare("SELECT COUNT(*) as today FROM activity_logs WHERE DATE(created_at) = CURDATE()");
        $todayStmt->execute();
        $today = $todayStmt->fetch(PDO::FETCH_ASSOC)['today'];

        $weekStmt = $db->prepare("SELECT COUNT(*) as week FROM activity_logs WHERE YEARWEEK(created_at) = YEARWEEK(CURDATE())");
        $weekStmt->execute();
        $week = $weekStmt->fetch(PDO::FETCH_ASSOC)['week'];

        $actionsStmt = $db->prepare("SELECT action, COUNT(*) as count FROM activity_logs GROUP BY action ORDER BY count DESC LIMIT 5");
        $actionsStmt->execute();
        $topActions = $actionsStmt->fetchAll(PDO::FETCH_ASSOC);

        return [
            'total' => $total,
            'today' => $today,
            'week' => $week,
            'topActions' => $topActions
        ];
    }
}
