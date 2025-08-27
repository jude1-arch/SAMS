<?php
include '../../includes/config.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $semester = trim($_POST['semester']);
    $start_year = $_POST['start_year'];
    $end_year = $_POST['end_year'];

    if (!empty($semester) && !empty($start_year) && !empty($end_year)) {
        $stmt = $conn->prepare("
            INSERT INTO settings (Semester, Start_year, End_year, Status)
            VALUES (?, ?, ?, 'Inactive')
        ");
        $stmt->bind_param("sii", $semester, $start_year, $end_year);

        if ($stmt->execute()) {
            header("Location: ../semester_master.php?status=added");
        } else {
            header("Location: ../semester_master.php?status=error");
        }

        $stmt->close();
    } else {
        header("Location: ../semester_master.php?status=missing");
    }

    exit;
}
?>
