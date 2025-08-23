<?php
include '../../includes/config.php';
session_start();

$isHeadAdmin = $_SESSION['is_head_admin'] ?? false;
$sessionCampusId = $_SESSION['campus_id'] ?? null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $program_code = trim($_POST['program_code'] ?? '');
    $program_description = trim($_POST['program_description'] ?? '');
    $department_id = $_POST['Department_id'] ?? '';

    // Campus ID comes from either the form (head admin) or session (campus admin)
    if ($isHeadAdmin) {
        $campus_id = $_POST['campus_id'] ?? '';
    } else {
        $campus_id = $sessionCampusId;
    }

    if (empty($program_code) || empty($program_description) || empty($department_id) || empty($campus_id)) {
        header("Location: ../program_master.php?status=missing");
        exit;
    }

    // Check for duplicates per campus
    $check_sql = "
        SELECT p.ID 
        FROM programs p
        JOIN departments d ON p.Department_id = d.ID
        WHERE p.Program_code = ? 
        AND d.campus_id = ?
        LIMIT 1
    ";
    $stmt = $conn->prepare($check_sql);
    $stmt->bind_param("si", $program_code, $campus_id);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        // Duplicate found in same campus
        header("Location: ../program_master.php?status=duplicate");
        exit;
    }
    $stmt->close();

    // Insert new program
    $insert_sql = "INSERT INTO programs (Program_code, Program_description, Department_id) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($insert_sql);
    $stmt->bind_param("ssi", $program_code, $program_description, $department_id);

    if ($stmt->execute()) {
        header("Location: ../program_master.php?status=added");
    } else {
        header("Location: ../program_master.php?status=add_error");
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: ../program_master.php?status=invalid");
    exit;
}
?>
