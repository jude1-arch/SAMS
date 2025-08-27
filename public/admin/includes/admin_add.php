<?php
include '../../includes/config.php';
session_start();

// Only head admin can add admins
if (!($_SESSION['is_head_admin'] ?? false)) {
    header("Location: ../main.php");
    exit;
}

if (isset($_POST['btnAddAdmin'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password']; // plain text, as per your setup
    $campus_id = intval($_POST['campus_id']);

    // Basic validation
    if (empty($username) || empty($password) || empty($campus_id)) {
        header("Location: ../admins.php?status=error");
        exit;
    }

    // Check for duplicate username
    $check = $conn->prepare("SELECT ID FROM accounts WHERE Username = ?");
    $check->bind_param("s", $username);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $check->close();
        header("Location: ../admins.php?status=username_taken");
        exit;
    }
    $check->close();

    // Check if this campus already has a campus admin
    $campusCheck = $conn->prepare("SELECT ID FROM accounts WHERE Account_type = 'campus_admin' AND Campus_ID = ?");
    $campusCheck->bind_param("i", $campus_id);
    $campusCheck->execute();
    $campusCheck->store_result();

    if ($campusCheck->num_rows > 0) {
        $campusCheck->close();
        header("Location: ../admins.php?status=campus_taken");
        exit;
    }
    $campusCheck->close();

    // Insert the new campus admin
    $stmt = $conn->prepare("INSERT INTO accounts (Username, Password, Account_type, Campus_ID) VALUES (?, ?, 'campus_admin', ?)");
    $stmt->bind_param("ssi", $username, $password, $campus_id);

    if ($stmt->execute()) {
        header("Location: ../admins.php?status=success");
    } else {
        header("Location: ../admins.php?status=error");
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: ../admins.php");
    exit;
}
