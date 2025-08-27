<?php
include '../../includes/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['id'], $_POST['department_code'], $_POST['department_description'], $_POST['campus_id'])) {

    $id = (int) $_POST['id'];  // cast to integer for security
    $code = trim($_POST['department_code']);
    $desc = trim($_POST['department_description']);
    $campus_id = (int) $_POST['campus_id'];

    if (!empty($id) && !empty($code) && !empty($desc) && !empty($campus_id)) {
        
        // Check for duplicate (excluding current record)
        $dup_stmt = $conn->prepare("
            SELECT COUNT(*) 
            FROM departments 
            WHERE Department_code = ? 
              AND campus_id = ? 
              AND ID != ?
        ");
        $dup_stmt->bind_param("sii", $code, $campus_id, $id);
        $dup_stmt->execute();
        $dup_stmt->bind_result($count);
        $dup_stmt->fetch();
        $dup_stmt->close();

        if ($count > 0) {
            // Duplicate found
            header("Location: ../department_master.php?status=duplicate");
            exit;
        }

        // Update if no duplicate
        $stmt = $conn->prepare("
            UPDATE departments 
            SET Department_code = ?, Department_description = ?, campus_id = ? 
            WHERE ID = ?
        ");
        $stmt->bind_param("ssii", $code, $desc, $campus_id, $id);

        if ($stmt->execute()) {
            $status = 'updated';
        } else {
            $status = 'error';
        }

        $stmt->close();
    } else {
        $status = 'empty';
    }

    header("Location: ../department_master.php?status=$status");
    exit;

} else {
    header("Location: ../department_master.php?status=unauthorized");
    exit;
}
