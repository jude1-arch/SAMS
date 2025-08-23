<?php
include('config.php');
if (isset($_GET['department_id'])) {
    $department_id = $_GET['department_id'];

    $query = "SELECT ID, Program FROM programs WHERE Department_ID = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $department_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $programs = [];
    while ($row = $result->fetch_assoc()) {
        $programs[] = $row;
    }

    echo json_encode($programs);
}
?>
