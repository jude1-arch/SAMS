<?php
// get-colleges.php

header('Content-Type: application/json');

// Get campusID from GET or POST
$campusID = $_GET['campusID'] ?? $_POST['campusID'] ?? null;

if (!$campusID) {
    echo json_encode([]); // return empty array if no campusID
    exit;
}

// Example: Replace with your actual database connection
$mysqli = new mysqli("localhost", "root", "", "db_sams");

if ($mysqli->connect_error) {
    echo json_encode([]);
    exit;
}

// Prepare statement to prevent SQL injection
$stmt = $mysqli->prepare("SELECT id, code, description FROM departments WHERE campus_id = ?");
$stmt->bind_param("i", $campusID);
$stmt->execute();
$result = $stmt->get_result();

$colleges = [];
while ($row = $result->fetch_assoc()) {
    $colleges[] = $row;
}

$stmt->close();
$mysqli->close();

echo json_encode($colleges);
