<?php
include '../../includes/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect and sanitize inputs
    $program_id = $_POST['program_id'] ?? '';
    $program_code = trim($_POST['program_code'] ?? '');
    $program_description = trim($_POST['program_description'] ?? '');
    $department_id = $_POST['Department_id'] ?? '';

    if ($program_id && $program_code && $program_description && $department_id) {

        // 1. Duplication check (ignore current program's own record)
        $check = $conn->prepare("
            SELECT COUNT(*) 
            FROM programs 
            WHERE Program_code = ? 
              AND Department_id = ? 
              AND ID != ?
        ");
        $check->bind_param("sii", $program_code, $department_id, $program_id);
        $check->execute();
        $check->bind_result($count);
        $check->fetch();
        $check->close();

        if ($count > 0) {
            // Duplicate found
            header("Location: ../program_master.php?status=duplicate");
            exit;
        }

        // 2. Proceed with update
        $stmt = $conn->prepare("
            UPDATE programs 
            SET Program_code = ?, Program_description = ?, Department_id = ? 
            WHERE ID = ?
        ");
        $stmt->bind_param("ssii", $program_code, $program_description, $department_id, $program_id);

        if ($stmt->execute()) {
            header("Location: ../program_master.php?status=updated");
        } else {
            header("Location: ../program_master.php?status=error");
        }
        $stmt->close();

    } else {
        // Missing fields
        header("Location: ../program_master.php?status=incomplete");
    }
} else {
    // Invalid access
    header("Location: ../program_master.php?status=unauthorized");
}
$conn->close();
?>
