<?php
include '../../includes/config.php';

$department_id = intval($_GET['department_id']);
$result = $conn->query("SELECT ID as id, Program_name as name FROM programs WHERE Department_ID = $department_id");

$programs = [];
while ($row = $result->fetch_assoc()) {
    $programs[] = $row;
}

header('Content-Type: application/json');
echo json_encode($programs);
?>
