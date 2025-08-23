<?php
include '../includes/config.php';
include 'includes/lock.php';

header('Content-Type: application/json'); // important

$account_id    = $_SESSION['account_id'] ?? 0;
$is_head_admin = $_SESSION['is_head_admin'] ?? false;
$campus_id     = $_SESSION['campus_id'] ?? null;

$type_filter   = $_GET['type_filter'] ?? '';
$offer_filter  = $_GET['offer_filter'] ?? '';
$campus_filter = $is_head_admin ? ($_GET['campus_filter'] ?? '') : $campus_id;

$query = "SELECT * FROM scholarships WHERE 1=1 ";

if (!$is_head_admin) {
    $query .= " AND (Type='Academic' OR (Type='Non-Academic' AND (Campus_ID = $campus_id OR Campus_ID IS NULL))) ";
}

if (!empty($campus_filter)) {
    $query .= " AND (Campus_ID = " . intval($campus_filter) . " OR Campus_ID IS NULL)";
}

if ($type_filter) {
    $query .= " AND Type='" . mysqli_real_escape_string($conn, $type_filter) . "'";
}

if ($offer_filter) {
    $query .= " AND Offer_Type='" . mysqli_real_escape_string($conn, $offer_filter) . "'";
}

$query .= " ORDER BY ID DESC";

$scholarships = mysqli_query($conn, $query);

// Map campuses
$campus_map = [];
$result = mysqli_query($conn, "SELECT ID, Campus FROM campuses");
while($campus = mysqli_fetch_assoc($result)) {
    $campus_map[$campus['ID']] = $campus['Campus'];
}

$data = [];
while($row = mysqli_fetch_assoc($scholarships)) {
    $row['Campus_Name'] = $row['Campus_ID'] ? ($campus_map[$row['Campus_ID']] ?? 'Unknown') : 'Uniwide';
    $data[] = $row;
}

echo json_encode($data);
