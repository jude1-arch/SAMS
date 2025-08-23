<?php
include '../../includes/config.php';

$id = $_GET['id'];

// First, deactivate all semesters
mysqli_query($conn, "UPDATE settings SET Status = 'Inactive'");

// Then activate the selected semester
$query = "UPDATE settings SET Status = 'Active' WHERE ID = $id";

if (mysqli_query($conn, $query)) {
    header("Location: ../semester_master.php?status=activate");
} else {
    header("Location: ../semester_master.php?status=error");
}
?>
