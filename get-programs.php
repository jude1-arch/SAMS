<?php
header('Content-Type: application/json');

// Get campusID and departmentCode from GET or POST
$campusID = $_GET['campusID'] ?? $_POST['campusID'] ?? null;
$departmentCode = $_GET['departmentCode'] ?? $_POST['departmentCode'] ?? null;

if (!$departmentCode || !$campusID) {
    echo json_encode([]); // return empty array if missing parameters
    exit;
}

// Database connection
$mysqli = new mysqli("localhost", "root", "", "db_sams");
if ($mysqli->connect_error) {
    echo json_encode([]);
    exit;
}

// Prepare statement to prevent SQL injection
$stmt = $mysqli->prepare("
    SELECT programs.id, programs.code 
    FROM programs 
    LEFT JOIN departments 
        ON programs.department_id = departments.id
    WHERE departments.code = ? 
      AND departments.campus_id = ?
");
$stmt->bind_param("si", $departmentCode, $campusID);
$stmt->execute();
$result = $stmt->get_result();

$programs = [];
while ($row = $result->fetch_assoc()) {
    $programs[] = $row;
}

$stmt->close();
$mysqli->close();

echo json_encode($programs);
