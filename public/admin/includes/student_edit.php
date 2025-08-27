<?php
include '../../includes/config.php';
session_start();

if (!isset($_SESSION['account_id'])) {
    header("Location: ../accounts.php?status=unauthorized");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password']; // Don't hash if empty
    $campus_id = intval($_POST['campus_id']);

    if (!empty($password)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE accounts SET Username = ?, Password = ?, Campus_ID = ? WHERE ID = ?");
        $stmt->bind_param("ssii", $username, $hashedPassword, $campus_id, $id);
    } else {
        $stmt = $conn->prepare("UPDATE accounts SET Username = ?, Campus_ID = ? WHERE ID = ?");
        $stmt->bind_param("sii", $username, $campus_id, $id);
    }

    if ($stmt->execute()) {
        header("Location: ../accounts.php?status=updated");
    } else {
        header("Location: ../accounts.php?status=update_error");
    }
    $stmt->close();
}
$conn->close();
