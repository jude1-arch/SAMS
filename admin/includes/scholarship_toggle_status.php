<?php
include '../../includes/config.php';
session_start();

$account_id = $_SESSION['account_id'] ?? 0;
$is_head_admin = $_SESSION['is_head_admin'] ?? false;
$campus_id = $_SESSION['campus_id'] ?? null;

if(isset($_GET['id'], $_GET['action'])) {
    $scholarship_id = intval($_GET['id']);
    $action = $_GET['action'];

    // Get scholarship info
    $sql = "SELECT Type, Campus_ID FROM scholarships WHERE ID=$scholarship_id";
    $result = mysqli_query($conn, $sql);
    if($row = mysqli_fetch_assoc($result)) {

        // Authorization check
        if($row['Type'] === 'Academic' && !$is_head_admin) {
            header("Location: ../scholarship_master.php?status=forbidden");
            exit;
        }
        if($row['Type'] === 'Non-Academic' && !$is_head_admin && $row['Campus_ID'] != $campus_id) {
            header("Location: ../scholarship_master.php?status=forbidden");
            exit;
        }

        // Determine new status
        if($action === 'Activate') $new_status = 'Active';
        elseif($action === 'Deactivate') $new_status = 'Inactive';
        else {
            header("Location: ../scholarship_master.php?status=invalid");
            exit;
        }

        // Update status
        $stmt = $conn->prepare("UPDATE scholarships SET Status=? WHERE ID=?");
        $stmt->bind_param("si", $new_status, $scholarship_id);
        $stmt->execute();
        $stmt->close();

        header("Location: ../scholarship_master.php?status=status_updated");
        exit;
    } else {
        header("Location: ../scholarship_master.php?status=notfound");
        exit;
    }
} else {
    header("Location: ../scholarship_master.php?status=invalid");
    exit;
}
?>
