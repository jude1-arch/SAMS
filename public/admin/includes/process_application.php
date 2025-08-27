<?php
include '../../includes/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $application_id = intval($_POST['application_id']);
    $action = $_POST['action'] ?? '';
    $remark = $_POST['remark'] ?? null;

    if ($application_id && in_array($action, ['approve', 'reject'])) {

        if ($action === 'approve') {
            $new_status = 'Approved';
            $stmt = $conn->prepare("UPDATE applications SET Application_Status = ?, Remark = NULL WHERE ID = ?");
            $stmt->bind_param("si", $new_status, $application_id);

        } elseif ($action === 'reject') {
            if (empty($remark)) {
                http_response_code(400);
                echo "remark_required";
                exit;
            }
            $new_status = 'Rejected';
            $stmt = $conn->prepare("UPDATE applications SET Application_Status = ?, Remark = ? WHERE ID = ?");
            $stmt->bind_param("ssi", $new_status, $remark, $application_id);
        }

        if ($stmt->execute()) {
            http_response_code(200);
            echo "success";
        } else {
            http_response_code(500);
            echo "error";
        }

        $stmt->close();
    } else {
        http_response_code(400);
        echo "invalid";
    }
} else {
    http_response_code(405); // Method Not Allowed
    echo "method_not_allowed";
}
exit;
