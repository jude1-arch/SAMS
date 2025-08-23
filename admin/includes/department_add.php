<?php
include '../../includes/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && 
    isset($_POST['department_code'], $_POST['department_description'], $_POST['campus_id'])) {

    $code = mysqli_real_escape_string($conn, trim($_POST['department_code']));
    $desc = mysqli_real_escape_string($conn, trim($_POST['department_description']));
    $campus_id = mysqli_real_escape_string($conn, $_POST['campus_id']);

    if (!empty($code) && !empty($desc) && !empty($campus_id)) {

        // Check for duplicate within the same campus
        $checkQuery = "
            SELECT 1 FROM departments 
            WHERE campus_id = '$campus_id' 
              AND (Department_code = '$code' OR Department_description = '$desc')
            LIMIT 1
        ";
        $checkResult = mysqli_query($conn, $checkQuery);

        if (mysqli_num_rows($checkResult) > 0) {
            $status = 'duplicate';
        } else {
            $query = "INSERT INTO departments (Department_code, Department_description, campus_id) 
                      VALUES ('$code', '$desc', '$campus_id')";
            $status = mysqli_query($conn, $query) ? 'added' : 'error';
        }
    } else {
        $status = 'empty';
    }

    header("Location: ../department_master.php?status=$status");
    exit;
} else {
    header("Location: ../department_master.php?status=unauthorized");
    exit;
}
