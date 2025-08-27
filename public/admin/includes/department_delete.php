<?php
include '../../includes/config.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // Sanitize and convert to integer

    mysqli_report(MYSQLI_REPORT_OFF); // Prevent fatal error on foreign key issues

    $query = "DELETE FROM departments WHERE ID = $id";

    try {
        if (mysqli_query($conn, $query)) {
            header("Location: ../department_master.php?status=deleted");
        } else {
            header("Location: ../department_master.php?status=foreign_key_block");
        }
    } catch (mysqli_sql_exception $e) {
        header("Location: ../department_master.php?status=foreign_key_block");
    }
} else {
    header("Location: ../department_master.php?status=unauthorized");
}
?>
