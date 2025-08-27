<?php
include '../../includes/config.php';
session_start();

if (!isset($_SESSION['account_id']) || $_SESSION['is_head_admin'] !== true && $_SESSION['campus_id'] !== $_GET['campus_id']) {
    header("Location: ../accounts.php?status=unauthorized");
    exit;
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Optional: Prevent deleting head admin or campus admin accounts
    $check = $conn->prepare("SELECT Account_type FROM accounts WHERE ID = ?");
    $check->bind_param("i", $id);
    $check->execute();
    $check->bind_result($type);
    $check->fetch();
    $check->close();

    if (in_array($type, ['head_admin', 'campus_admin'])) {
        header("Location: ../accounts.php?status=restricted");
        exit;
    }

    $stmt = $conn->prepare("DELETE FROM accounts WHERE ID = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: ../accounts.php?status=deleted");
    } else {
        header("Location: ../accounts.php?status=delete_error");
    }
    $stmt->close();
} else {
    header("Location: ../accounts.php?status=invalid");
}
$conn->close();
