<?php
include('config.php');
if (isset($_GET['campus_id'])) {
    $campus_id = $_GET['campus_id'];

    $query = "SELECT ID, Department FROM departments WHERE Campus_ID = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $campus_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $departments = [];
    while ($row = $result->fetch_assoc()) {
        $departments[] = $row;
    }

    echo json_encode($departments);
}
?>
