<?php
include '../../includes/config.php';
session_start();

// Security: only head admin can delete admins
if (!($_SESSION['is_head_admin'] ?? false)) {
    header("Location: ../admins.php?status=error");
    exit;
}

// Must have a valid ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: ../admins.php?status=error");
    exit;
}

$id = intval($_GET['id']);

// Only delete campus_admin accounts
$delete = $conn->prepare("DELETE FROM accounts WHERE ID = ? AND Account_type = 'campus_admin'");
$delete->bind_param("i", $id);

if ($delete->execute() && $delete->affected_rows > 0) {
    header("Location: ../admins.php?status=deleted");
} else {
    header("Location: ../admins.php?status=error");
}

$delete->close();
$conn->close();
exit;
