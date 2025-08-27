<?php
function queryWithFilter(mysqli $conn, string $baseQuery, array $filters = []): array
{
    $query = $baseQuery . " WHERE 1=1";
    $params = [];
    $types = '';
    $conditions = [];

    foreach ($filters as $filter) {
        if (!empty($filter['condition'])) {
            $conditions[] = $filter['condition'];
            if (!empty($filter['params'])) {
                $params = array_merge($params, $filter['params']);
                $types .= $filter['types'];
            }
        }
    }

    if ($conditions) {
        $query .= " AND " . implode(" AND ", $conditions);
    }

    $query .= " ORDER BY ID DESC";
    $stmt = $conn->prepare($query);
    if ($params) {
        $stmt->bind_param($types, ...$params);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    $rows = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    return $rows;
}
