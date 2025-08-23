<?php
include '../../includes/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id         = $_POST['semester_id'];
    $semester   = $_POST['semester'];
    $start_year = $_POST['start_year'];
    $end_year   = $_POST['end_year'];

    // Basic validation
    if (empty($id) || empty($semester) || empty($start_year) || empty($end_year)) {
        header("Location: ../semester_master.php?status=error");
        exit;
    }

    $query = "UPDATE settings 
              SET Semester = '$semester', Start_year = '$start_year', End_year = '$end_year' 
              WHERE ID = $id";

    if (mysqli_query($conn, $query)) {
        header("Location: ../semester_master.php?status=updated");
    } else {
        header("Location: ../semester_master.php?status=error");
    }
} else {
    header("Location: ../semester_master.php?status=invalid_request");
}
?>
