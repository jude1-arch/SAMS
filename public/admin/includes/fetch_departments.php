<?php
include '../../includes/config.php';

$campus_id = $_GET['campus_id'] ?? null;

if ($campus_id) {
    $departments = mysqli_query($conn, "SELECT ID, Department_description AS department_description FROM departments WHERE campus_id = '$campus_id'");
    $result = [];

    while ($row = mysqli_fetch_assoc($departments)) {
        $result[] = $row;
    }

    header('Content-Type: application/json');
    echo json_encode($result);
}
?>
