<?php
config("database");
if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_SESSION['username']) &&
    isset($_SESSION['account_id']) &&
    isset($_FILES) &&
    isset($_POST['sid'])
) {
    $allowedTypes = ['jpg', 'jpeg', 'png', 'pdf'];
    $uploadDir = BASE_PATH . "/public/uploads/";
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

    $scholarship_id = $_POST['sid'];
    $stmt = conn->prepare("SELECT required_document FROM scholarships WHERE ID = ?");
    $stmt->execute([$scholarship_id]);
    $reqResult = $stmt->get_result();
    $requirements = $reqResult->fetch_assoc();
    $requiredDocs = array_map('trim', explode('|', $requirements['required_document']));
    $documents = [];
    $documentsError = [];
    foreach ($requiredDocs as $docName) {
        if (!isset($_FILES['documents']['name'][$docName]) || empty($_FILES['documents']['name'][$docName])) {
            $documentsError["r-$docName-err"] = "$docName is required";
        } else {
            $filename = $_FILES['documents']['name'][$docName];
            $tmpName = $_FILES['documents']['tmp_name'][$docName];
            $fileExt = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

            if (!in_array($fileExt, $allowedTypes)) {
                $documentsError["r-$docName-err"] = "Invalid file type for document: $docName. Allowed: " . implode(" | ", $allowedTypes);
            } else {
                $newFileName = time() . '_' . uniqid() . '.' . $fileExt;
                $targetFilePath = $uploadDir . $newFileName;
                $documents[] = [
                    "tmpName" => $tmpName,
                    "targetFilePath" => $targetFilePath,
                    "newFileName" => $newFileName,
                    "docName" => $docName
                ];
            }
        }
    }
    foreach ($documentsError as $error) {
        if ($error !== null) {
            http_response_code(422);
            echo json_encode([
                "success" => false,
                "error" => "Validation failed. Please check your requirements and try again.",
                "field_errors" => $documentsError
            ]);
            exit;
        }
    }
    $accountId = $_SESSION['account_id'];
    $applicantStmt = conn->prepare("SELECT ID FROM applicants WHERE Account_id = ?");
    $applicantStmt->execute([$accountId]);
    $applicantRes = $applicantStmt->get_result();
    $applicant_id = $applicantRes->fetch_assoc()['ID'];
    $applicantStmt->close();

    $settingStmt = conn->prepare("SELECT ID FROM settings WHERE Status = 'Active'");
    $settingStmt->execute();
    $settingRes = $settingStmt->get_result();
    $setting_id = $settingRes->fetch_assoc()['ID'];
    $settingStmt->close();

    conn->begin_transaction();

    try {
        $stmt = conn->prepare("INSERT INTO applications 
        (scholarship_id, applicant_id, setting_id, Application_status, IsRenewal, date_submitted)
        VALUES (?, ?, ?, 'Pending', 1, NOW())");
        if (!$stmt->execute([$scholarship_id, $applicant_id, $setting_id])) {
            throw new Exception("Failed to insert application: " . $stmt->error);
        }
        $application_id = $stmt->insert_id;
        $stmt->close();

        foreach ($documents as $doc) {
            if (!move_uploaded_file($doc['tmpName'], $doc['targetFilePath'])) {
                throw new Exception("Failed to upload file: " . $doc['newFileName']);
            }

            $stmt = conn->prepare("INSERT INTO documents (application_id, File_name, document_type) VALUES (?, ?, ?)");
            $stmt->bind_param("iss", $application_id, $doc['newFileName'], $doc['docName']);
            if (!$stmt->execute()) {
                throw new Exception("Failed to insert document: " . $stmt->error);
            }
            $stmt->close();
        }

        conn->commit();
        echo json_encode([
            "success" => true,
            "message" => "Scholarship has been applied for renewal.",
        ]);
    } catch (Exception $e) {
        conn->rollback();

        foreach ($documents as $doc) {
            if (file_exists($doc['targetFilePath'])) {
                unlink($doc['targetFilePath']);
            }
        }

        echo json_encode([
            "success" => false,
            "message" => "Application failed: " . $e->getMessage(),
        ]);
    }

    exit;
} else {
    errorPage(403);
}
