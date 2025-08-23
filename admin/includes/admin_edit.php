<?php
include '../../includes/config.php';
session_start();

// Ensure only head admins can proceed
if (!($_SESSION['is_head_admin'] ?? false)) {
    header("Location: ../main.php");
    exit;
}

if (isset($_POST['btnEditAdmin'])) {
    $id = intval($_POST['id']);
    $username = trim($_POST['username']);
    $password = $_POST['password'] ?? '';
    $campus_id = intval($_POST['campus_id']);

    // Validate required fields
    if (empty($id) || empty($username) || empty($campus_id)) {
        header("Location: ../admins.php?status=error");
        exit;
    }

    // Check for duplicate username (exclude current ID)
    $check = $conn->prepare("SELECT ID FROM accounts WHERE Username = ? AND ID != ?");
    $check->bind_param("si", $username, $id);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $check->close();
        header("Location: ../admins.php?status=username_taken");
        exit;
    }
    $check->close();

    // Prepare update statement
    if (!empty($password)) {
        $stmt = $conn->prepare("UPDATE accounts SET Username = ?, Password = ?, Campus_ID = ? WHERE ID = ?");
        $stmt->bind_param("ssii", $username, $password, $campus_id, $id);
    } else {
        $stmt = $conn->prepare("UPDATE accounts SET Username = ?, Campus_ID = ? WHERE ID = ?");
        $stmt->bind_param("sii", $username, $campus_id, $id);
    }

    // Execute update
    if ($stmt->execute()) {
        header("Location: ../admins.php?status=updated");
    } else {
        header("Location: ../admins.php?status=error");
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: ../admins.php");
    exit;
}
