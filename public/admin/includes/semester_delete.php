<?php
include '../../includes/config.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: ../semester.php?status=error");
    exit;
}

$id = intval($_GET['id']);

try {
    $stmt = $conn->prepare("DELETE FROM settings WHERE ID = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            header("Location: ../semester_master.php?status=deleted");
        } else {
            header("Location: ../semester_master.php?status=error");
        }
    } else {
        header("Location: ../semester_master.php?status=foreign_key_block");
    }

    $stmt->close();
} catch (mysqli_sql_exception $e) {
    header("Location: ../semester_master.php?status=foreign_key_block");
}

$conn->close();
