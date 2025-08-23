<?php
include '../../includes/config.php';
session_start();

$account_id   = $_SESSION['account_id'] ?? 0;
$is_head_admin = $_SESSION['is_head_admin'] ?? false;
$campus_id     = $_SESSION['campus_id'] ?? null;

// Get scholarship ID
$scholarship_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($scholarship_id <= 0) {
    header("Location: ../scholarship_master.php?status=notfound");
    exit;
}

// Get scholarship info
$stmt = $conn->prepare("SELECT Type, Campus_ID FROM scholarships WHERE ID = ?");
$stmt->bind_param("i", $scholarship_id);
$stmt->execute();
$result = $stmt->get_result();
$sch = $result->fetch_assoc();
$stmt->close();

if (!$sch) {
    header("Location: ../scholarship_master.php?status=notfound");
    exit;
}

$type          = $sch['Type'];
$sch_campus_id = $sch['Campus_ID'];

// Permission rules
$can_delete = false;

if ($is_head_admin && $type === 'Academic') {
    // Head admin can delete academics
    $can_delete = true;
} elseif (!$is_head_admin && $type !== 'Academic' && $campus_id == $sch_campus_id) {
    // Campus admin can delete non-academics in their campus
    $can_delete = true;
}

if (!$can_delete) {
    header("Location: ../scholarship_master.php?status=forbidden_delete");
    exit;
}

// Delete
$del = $conn->prepare("DELETE FROM scholarships WHERE ID = ?");
$del->bind_param("i", $scholarship_id);
$del->execute();
$del->close();

header("Location: ../scholarship_master.php?status=deleted");
exit;
?>
