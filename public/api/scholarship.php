<?php
config("database");
repository("scholarship");
if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_SESSION['username'])  &&
    isset($_SESSION['admin'])  &&
    $_SESSION['admin'] === true &&
    $_SESSION['campus_id'] !== null
) { // Create Scholarship
    $campus_id = $_SESSION['campus_id'] ?? null;

    $scholarshipName = sanitize($_POST['scholarship-name']);
    $scholarshipType = sanitize($_POST['scholarship-type']);
    $scholarshipDescription = sanitize($_POST['scholarship-description']);
    $scholarshipDetails = sanitize($_POST['scholarship-details']);
    $scholarshipDeadline = sanitize($_POST['scholarship-deadline']);
    $scholarshipAmount = sanitize($_POST['scholarship-amount'], 'float');
    $scholarshipSponsor = sanitize($_POST['scholarship-sponsor']);
    $scholarshipOfferType = sanitize($_POST['scholarship-offer-type']);
    $required_document = $_POST['required_document'];
    $requirementsErr = [];
    foreach ($required_document as $key => $rd) {
        $requirementsErr["scholarship-requirement-err-" . $key] = validateField(
            $rd,
            'string',
            true,
            "Requirement Name"
        );
    }
    $fieldErrors = [
        "scholarship-name-err" => validateField(
            $scholarshipName,
            'string',
            true,
            "Scholarship Name",
            ["maxLen" => 50]
        ),
        "scholarship-type-err" => validateField($scholarshipType, 'string', true, "Type", [
            "maxLen" => 50
        ]),
        "scholarship-description-err" => validateField($scholarshipDescription, 'string', true, "Description", [
            "maxLen" => 50
        ]),
        "scholarship-details-err" => validateField($scholarshipDetails, 'string', false, "Details", [
            "maxLen" => 2500
        ]),
        "scholarship-deadline-err" => validateField($scholarshipDeadline, 'date', true, "Deadline"),
        "scholarship-amount-err" => validateField($scholarshipAmount, 'number', true, "Amount", 0, true, 5000, true, 1000),
        "scholarship-sponsor-err" => validateField($scholarshipSponsor, 'string', true, "Sponsor", [
            "maxLen" => 50
        ]),
        "scholarship-offer-type-err" => validateField($scholarshipOfferType, 'string', true, "Offer Type"),
        ...$requirementsErr
    ];
    foreach ($fieldErrors as $error) {
        if ($error !== null) {
            http_response_code(422);
            echo json_encode([
                "success" => false,
                "error" => "Validation failed. Please check the form and try again.",
                "field_errors" => $fieldErrors
            ]);
            exit;
        }
    }
    $renewable = isset($_POST['renewable']) ? 1 : 0;
    $exclusive = isset($_POST['exclusive']) ? 1 : 0;
    $required_document = '';
    if (isset($_POST['required_document']) && is_array($_POST['required_document'])) {
        $requirements = array_filter(array_map('trim', $_POST['required_document']));
        $required_document = implode("|", $requirements);
    }

    $duplicate = getNumberOfScholarshipDuplicate(conn, $campus_id, $scholarshipName, $scholarshipType);

    if ($duplicate > 0) {
        http_response_code(409);
        echo json_encode([
            "success" => false,
            "error" => "A scholarship with this type already exists.",
        ]);
        exit;
    }
    if (createOneScholarship(conn, $scholarshipName, $scholarshipDescription, $scholarshipDetails, $scholarshipDeadline, $scholarshipAmount, $scholarshipSponsor, $required_document, $scholarshipType, $renewable, $exclusive, $campus_id, $scholarshipOfferType)) {
        echo json_encode([
            "success" => true,
            "message" => "The scholarship was successfully created.",
        ]);
        exit;
    }
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "error" => "Scholarship was not created due to internal server error.",
    ]);
    exit;
} else if (
    $_SERVER['REQUEST_METHOD'] === 'PUT' &&
    isset($_SESSION['username'])  &&
    isset($_SESSION['admin'])  &&
    $_SESSION['admin'] === true &&
    $_SESSION['campus_id'] !== null
) { // Edit Scholarship
    $rawData = file_get_contents("php://input");
    $data = json_decode($rawData, true);

    $campus_id = $_SESSION['campus_id'] ?? null;

    $scholarshipName = sanitize($data['e-scholarship-name']);
    $scholarshipType = sanitize($data['e-scholarship-type']);
    $scholarshipDescription = sanitize($data['e-scholarship-description']);
    $scholarshipDetails = sanitize($data['e-scholarship-details']);
    $scholarshipDeadline = sanitize($data['e-scholarship-deadline']);
    $scholarshipAmount = sanitize($data['e-scholarship-amount'], 'float');
    $scholarshipSponsor = sanitize($data['e-scholarship-sponsor']);
    $scholarshipOfferType = sanitize($data['e-scholarship-offer-type']);
    $required_document = $data['e_required_document[]'];
    $sid = $data['sid'];
    $requirementsErr = [];
    if (is_array($required_document)) {
        foreach ($required_document as $key => $rd) {
            $requirementsErr["e-scholarship-requirement-err-" . $key] = validateField(
                $rd,
                'string',
                true,
                "Requirement Name"
            );
        }
    } else {
        $requirementsErr["e-scholarship-requirement-err-0"] = validateField(
            $required_document,
            'string',
            true,
            "Requirement Name"
        );
    }
    $fieldErrors = [
        "e-scholarship-name-err" => validateField(
            $scholarshipName,
            'string',
            true,
            "Scholarship Name",
            ["maxLen" => 50]
        ),
        "e-scholarship-type-err" => validateField($scholarshipType, 'string', true, "Type", [
            "maxLen" => 50
        ]),
        "e-scholarship-description-err" => validateField($scholarshipDescription, 'string', true, "Description", [
            "maxLen" => 50
        ]),
        "e-scholarship-details-err" => validateField($scholarshipDetails, 'string', false, "Details", [
            "maxLen" => 2500
        ]),
        "e-scholarship-deadline-err" => validateField($scholarshipDeadline, 'date', true, "Deadline"),
        "e-scholarship-amount-err" => validateField($scholarshipAmount, 'number', true, "Amount", 0, true, 5000, true, 1000),
        "e-scholarship-sponsor-err" => validateField($scholarshipSponsor, 'string', true, "Sponsor", [
            "maxLen" => 50
        ]),
        "e-scholarship-offer-type-err" => validateField($scholarshipOfferType, 'string', true, "Offer Type"),
        ...$requirementsErr
    ];
    foreach ($fieldErrors as $error) {
        if ($error !== null) {
            http_response_code(422);
            echo json_encode([
                "success" => false,
                "error" => "Validation failed. Please check the form and try again.",
                "field_errors" => $fieldErrors
            ]);
            exit;
        }
    }
    $renewable = $data['e-renewable'] ? 1 : 0;
    $exclusive = $data['e-exclusive'] ? 1 : 0;
    if (isset($data['e_required_document[]']) && is_array($data['e_required_document[]'])) {
        $requirements = array_filter(array_map('trim', $data['e_required_document[]']));
        $required_document = implode("|", $requirements);
    }

    $duplicate = getNumberOfScholarshipDuplicate(conn, $campus_id, $scholarshipName, $scholarshipType, $sid);

    if ($duplicate > 0) {
        http_response_code(409);
        echo json_encode([
            "success" => false,
            "error" => "A scholarship with this name and type already exists.",
        ]);
        exit;
    }
    $isDataChanged = updateScholarship(conn, $scholarshipName, $scholarshipDescription, $scholarshipDetails, $scholarshipDeadline, $scholarshipAmount, $scholarshipSponsor, $required_document, $scholarshipType, $renewable, $exclusive, $scholarshipOfferType, $sid);
    if ($isDataChanged > 0) {
        echo json_encode([
            "success" => true,
            "message" => "The scholarship was successfully udpated.",
        ]);
        exit;
    } else {
        echo json_encode([
            "success" => true,
            "message" => "No changes has been saved.",
        ]);
        exit;
    }
} else if (
    $_SERVER['REQUEST_METHOD'] === 'PATCH' &&
    isset($_SESSION['username'])  &&
    isset($_SESSION['admin'])  &&
    $_SESSION['admin'] === true &&
    $_SESSION['campus_id'] !== null
) { // Toggle Status
    $rawData = file_get_contents("php://input");
    $data = json_decode($rawData, true);

    $campus_id = $_SESSION['campus_id'] ?? null;

    $sid = $data['sid'] ?? 0;
    $scholarship = getOneScholarshipByID(conn, $sid, $campus_id);
    if ($scholarship === null) {
        http_response_code(404);
        echo json_encode([
            "success" => true,
            "message" => "Scholarship doesn't exist or you don't have permission to update it"
        ]);
        exit;
    }
    $scholarshipCurrentStatus = $scholarship['Status'];
    $status = "Active";
    $msg = "activated";
    if ($scholarshipCurrentStatus === "Active") {
        $status = "Inactive";
        $msg = "deactivated";
    }
    $isDataChanged = updateOneScholarshipStatus(conn, $sid, $status);
    if ($isDataChanged > 0) {
        echo json_encode([
            "success" => true,
            "message" => "The scholarship was successfully $msg.",
        ]);
        exit;
    } else {
        echo json_encode([
            "success" => true,
            "message" => "No changes has been saved.",
        ]);
        exit;
    }
} else if (
    $_SERVER['REQUEST_METHOD'] === 'DELETE' &&
    isset($_SESSION['username'])  &&
    isset($_SESSION['admin'])  &&
    $_SESSION['admin'] === true &&
    $_SESSION['campus_id'] !== null
) { // Delete Scholarship
    $rawData = file_get_contents("php://input");
    $data = json_decode($rawData, true);

    $campus_id = $_SESSION['campus_id'] ?? null;

    $sid = $data['sid'] ?? 0;
    $scholarship = getOneScholarshipByID(conn, $sid, $campus_id);
    if ($scholarship === null) {
        http_response_code(404);
        echo json_encode([
            "success" => true,
            "message" => "Scholarship doesn't exist or you don't have permission to delete it"
        ]);
        exit;
    }
    $isDeleted = deleteOneScholarship(conn, $sid);
    if ($isDeleted > 0) {
        echo json_encode([
            "success" => true,
            "message" => "The scholarship was successfully deleted.",
        ]);
        exit;
    } else {
        echo json_encode([
            "success" => true,
            "message" => "No scholarship has been deleted.",
        ]);
        exit;
    }
} else {
    errorPage(403);
}
