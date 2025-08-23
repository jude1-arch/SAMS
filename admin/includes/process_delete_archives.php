<?php
include '../../includes/config.php'; // Adjust path as needed

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Debug print (you can remove this once confirmed working)
    // echo '<pre>'; print_r($_POST['delete_ids']); echo '</pre>'; exit;

    if (isset($_POST['delete_ids']) && is_array($_POST['delete_ids'])) {
        $delete_ids = $_POST['delete_ids'];

        // Optional: use IN clause for better performance
        $ids_string = implode(',', array_map('intval', $delete_ids));
        $query = "DELETE FROM applicants WHERE ID IN ($ids_string)";
        mysqli_query($conn, $query);

        header("Location: ../archives.php?deleted=1");
        exit;
    } else {
        // No IDs selected
        header("Location: ../archives.php?deleted=0");
        exit;
    }
} else {
    // Not a POST request
    header("Location: ../archives.php");
    exit;
}
?>
