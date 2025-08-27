<?php
include '../../includes/config.php';
session_start();

$account_id = $_SESSION['account_id'] ?? 0;
$is_head_admin = $_SESSION['is_head_admin'] ?? false;
$campus_id = $_SESSION['campus_id'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['addScholarship'])) {
    $type = mysqli_real_escape_string($conn, $_POST['type']); 
    $scholarship_type = mysqli_real_escape_string($conn, $_POST['scholarship_type']); 
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $details = mysqli_real_escape_string($conn, $_POST['details']);
    $deadline = mysqli_real_escape_string($conn, $_POST['deadline']);
    $amount = floatval($_POST['amount']);
    $sponsor = mysqli_real_escape_string($conn, $_POST['sponsor']);
    $offer_type = mysqli_real_escape_string($conn, $_POST['offer_type']); 

    $required_document = '';
    if (isset($_POST['required_document']) && is_array($_POST['required_document'])) {
        $requirements = array_filter(array_map('trim', $_POST['required_document']));
        $required_document = implode("\n", $requirements);
    }

    $sch_campus_id = ($type === 'Academic') ? NULL : $campus_id;

    $dup_stmt = $conn->prepare("
        SELECT ID FROM scholarships 
        WHERE Scholarship_type = ? 
          AND Type = ? 
          AND (Campus_ID = ? OR (Campus_ID IS NULL AND ? IS NULL))
        LIMIT 1
    ");
    $dup_stmt->bind_param("ssii", $scholarship_type, $type, $sch_campus_id, $sch_campus_id);
    $dup_stmt->execute();
    $dup_stmt->store_result();

    if ($dup_stmt->num_rows > 0) {
        $dup_stmt->close();
        header("Location: ../scholarship_master.php?status=duplicate");
        exit;
    }
    $dup_stmt->close();

    $stmt = $conn->prepare("INSERT INTO scholarships 
        (Scholarship_type, Scholarship_description, Details, Deadline, Amount, Sponsor, required_document, Type, Campus_ID, Status, Offer_Type) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'Active', ?)");
    $stmt->bind_param(
        "ssssdsssis", 
        $scholarship_type, 
        $description, 
        $details, 
        $deadline, 
        $amount, 
        $sponsor, 
        $required_document, 
        $type, 
        $sch_campus_id, 
        $offer_type
    );
    $stmt->execute();
    $stmt->close();

    header("Location: ../scholarship_master.php?status=success");
    exit;
}
?>
