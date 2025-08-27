<?php
include '../../includes/config.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    mysqli_report(MYSQLI_REPORT_OFF); // Disable fatal error on FK violations

    // Check if program exists
    $check_query = $conn->prepare("SELECT ID FROM programs WHERE ID = ?");
    $check_query->bind_param("i", $id);
    $check_query->execute();
    $check_query->store_result();

    if ($check_query->num_rows > 0) {
        $check_query->close();

        // Proceed with delete
        $delete_query = $conn->prepare("DELETE FROM programs WHERE ID = ?");
        $delete_query->bind_param("i", $id);

        try {
            if ($delete_query->execute()) {
                header("Location: ../program_master.php?status=deleted");
            } else {
                if (mysqli_errno($conn) == 1451) {
                    // Foreign key constraint error
                    header("Location: ../program_master.php?status=foreign_key_block");
                } else {
                    header("Location: ../program_master.php?status=delete_error");
                }
            }
        } catch (mysqli_sql_exception $e) {
            header("Location: ../program_master.php?status=foreign_key_block");
        }

        $delete_query->close();
    } else {
        $check_query->close();
        header("Location: ../program_master.php?status=not_found");
    }
} else {
    header("Location: ../program_master.php?status=invalid");
}
?>
