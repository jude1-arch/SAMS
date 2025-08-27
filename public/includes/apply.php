<?php
include('config.php');

if (!isset($_SESSION['account_id'])) {
    echo "
    <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    <script>
        Swal.fire({
            icon: 'warning',
            title: 'Session Expired',
            text: 'Please login again.',
            confirmButtonText: 'Login'
        }).then(() => {
            window.location='../index.php';
        });
    </script>";
    exit;
}

if (!isset($_POST['btnApply'])) {
    echo "
    <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Invalid Access',
            text: 'You cannot access this page directly.',
            confirmButtonText: 'Back'
        }).then(() => {
            window.location='../main.php';
        });
    </script>";
    exit;
}

$account_id = $_SESSION['account_id'];

// --- Form Inputs ---
$id_number = $_POST['id_number'];
$first_name = $_POST['first_name'];
$middle_name = $_POST['middle_name'];
$last_name = $_POST['last_name'];
$year_level = $_POST['year_level'];
$sex = $_POST['sex'];
$birthdate = $_POST['birthdate'];
$age = $_POST['age'];
$marital_status = $_POST['marital_status'];
$religion = $_POST['religion'];
$contact_number = $_POST['contact_number'];
$citizenship = $_POST['citizenship'];
$sibling_order = $_POST['sibling_order'];
$indigenous_affiliation = $_POST['indigenous_affiliation'];
$monthlyincome_parents = $_POST['monthlyincome_parents'];
$address = $_POST['address'];
$status = 'Active';
$campus_id = $_POST['campus_id'];
$department_id = $_POST['department_id'];
$program_id = $_POST['program_id'];
$scholarship_id = $_POST['scholarship_id'];
$setting_id = $_POST['setting_id'];

// Check for duplicate application
// --- Get current scholarship category and offer type ---
$schCatType = $conn->prepare("SELECT Type, Offer_Type FROM scholarships WHERE ID = ? LIMIT 1");
$schCatType->bind_param("i", $scholarship_id);
$schCatType->execute();
$schCatType->bind_result($currentCategory, $currentOfferType);
$schCatType->fetch();
$schCatType->close();

// --- Check for duplicate by category & offer type in active semester ---
$dupCheck = $conn->prepare("
    SELECT a.ID 
    FROM applications a
    JOIN applicants ap ON a.applicant_id = ap.ID
    JOIN scholarships s ON a.scholarship_id = s.ID
    WHERE ap.account_id = ? 
      AND s.Type = ? 
      AND s.Offer_Type = ?
      AND a.setting_id = ?
    LIMIT 1
");
$dupCheck->bind_param("issi", $account_id, $currentCategory, $currentOfferType, $setting_id);
$dupCheck->execute();
$dupCheck->store_result();

if ($dupCheck->num_rows > 0) {
    echo "
    <!DOCTYPE html>
    <html lang='en'>
    <head>
        <meta charset='UTF-8'>
        <title>Duplicate Application</title>
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    </head>
    <body>
        <script>
            Swal.fire({
                icon: 'warning',
                title: 'Duplicate Application',
                text: 'You have already applied for a $currentCategory / $currentOfferType scholarship this semester.',
                timer: 3000,
                showConfirmButton: false
            }).then(() => {
                window.location = '../main.php';
            });
        </script>
    </body>
    </html>";
    exit;
}
$dupCheck->close();


// Validate required fields
$requiredFields = compact(
    'id_number',
    'first_name',
    'middle_name',
    'last_name',
    'year_level',
    'sex',
    'birthdate',
    'age',
    'marital_status',
    'religion',
    'contact_number',
    'citizenship',
    'sibling_order',
    'indigenous_affiliation',
    'monthlyincome_parents',
    'address',
    'status',
    'campus_id',
    'department_id',
    'program_id',
    'account_id',
    'scholarship_id',
    'setting_id'
);

foreach ($requiredFields as $key => $value) {
    if (empty($value)) {
        echo "
    <!DOCTYPE html>
    <html lang='en'>
    <head>
        <meta charset='UTF-8'>
        <title>Missing Field</title>
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    </head>
    <body>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Missing Field',
                text: 'Missing required field: $key',
                confirmButtonText: 'Go Back',
                confirmButtonColor: '#d33'
            }).then(() => {
                window.history.back();
            });
        </script>
    </body>
    </html>";
        exit;
    }
}

if (!isset($_FILES['documents'])) {
    echo "
    <!DOCTYPE html>
    <html lang='en'>
    <head>
        <meta charset='UTF-8'>
        <title>Missing Documents</title>
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    </head>
    <body>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Missing Documents',
                text: 'Please upload the required documents.',
                confirmButtonText: 'Go Back',
                confirmButtonColor: '#d33'
            }).then(() => {
                window.history.back();
            });
        </script>
    </body>
    </html>";
    exit;
}

$allowedTypes = ['jpg', 'jpeg', 'png', 'pdf'];
$uploadDir = "../uploads/";
if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

mysqli_begin_transaction($conn);

try {
    // --- Check if applicant exists ---
    $appCheck = $conn->prepare("SELECT ID FROM applicants WHERE account_id = ? LIMIT 1");
    $appCheck->bind_param("i", $account_id);
    $appCheck->execute();
    $appCheck->store_result();
    $appCheck->bind_result($applicant_id);
    $exists = $appCheck->fetch();
    $appCheck->close();

    if ($exists) {
        // Update existing applicant
        $updateStmt = $conn->prepare("UPDATE applicants SET
            Marital_Status=?, Religion=?, Contact_number=?, Citizenship=?, Sibling_order=?,
            Indigenous_Affiliation=?, MonthlyIncome_Parents=?, Address=?,
            Year_level=?, Sex=?, birthdate=?, Age=?,
            department_id=?, program_id=?
            WHERE ID=?");
        $updateStmt->bind_param(
            "sssssssssssiiii",
            $marital_status,
            $religion,
            $contact_number,
            $citizenship,
            $sibling_order,
            $indigenous_affiliation,
            $monthlyincome_parents,
            $address,
            $year_level,
            $sex,
            $birthdate,
            $age,
            $department_id,
            $program_id,
            $applicant_id
        );
        if (!$updateStmt->execute()) {
            throw new Exception("Applicant Update Error: " . $updateStmt->error);
        }
        $updateStmt->close();
    } else {
        // Insert new applicant
        $stmt = $conn->prepare("INSERT INTO applicants (
            ID_Number, First_name, Middle_name, Last_name,
            Year_level, Sex, birthdate, Age, Marital_Status,
            Religion, Contact_number, Citizenship, Sibling_order,
            Indigenous_Affiliation, MonthlyIncome_Parents, Address,
            Status, campus_id, department_id, program_id, account_id
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param(
            "sssssssississssssiiii",
            $id_number,
            $first_name,
            $middle_name,
            $last_name,
            $year_level,
            $sex,
            $birthdate,
            $age,
            $marital_status,
            $religion,
            $contact_number,
            $citizenship,
            $sibling_order,
            $indigenous_affiliation,
            $monthlyincome_parents,
            $address,
            $status,
            $campus_id,
            $department_id,
            $program_id,
            $account_id
        );
        if (!$stmt->execute()) {
            throw new Exception("Applicant Insert Error: " . $stmt->error);
        }
        $applicant_id = $stmt->insert_id;
        $stmt->close();
    }

    // --- Insert Application ---
    $stmt = $conn->prepare("INSERT INTO applications 
        (scholarship_id, applicant_id, setting_id, Application_status, date_submitted)
        VALUES (?, ?, ?, 'Pending', NOW())");
    $stmt->bind_param("iii", $scholarship_id, $applicant_id, $setting_id);

    if (!$stmt->execute()) {
        throw new Exception("Application Insert Error: " . $stmt->error);
    }
    $application_id = $stmt->insert_id;
    $stmt->close();

    // --- Upload Documents ---
    $req = mysqli_query($conn, "SELECT required_document FROM scholarships WHERE ID = $scholarship_id");
    if (!$req || mysqli_num_rows($req) == 0) {
        throw new Exception("Scholarship document requirements not found.");
    }
    $docRow = mysqli_fetch_assoc($req);
    $requiredDocs = array_map('trim', explode('|', $docRow['required_document']));

    foreach ($requiredDocs as $docName) {
        if (!isset($_FILES['documents']['name'][$docName]) || empty($_FILES['documents']['name'][$docName])) {
            throw new Exception("Missing upload for document: $docName.");
        }

        $filename = $_FILES['documents']['name'][$docName];
        $tmpName = $_FILES['documents']['tmp_name'][$docName];
        $fileExt = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        if (!in_array($fileExt, $allowedTypes)) {
            throw new Exception("Invalid file type for document: $docName. Allowed: JPG, PNG, PDF.");
        }

        $newFileName = time() . '_' . uniqid() . '.' . $fileExt;
        $targetFilePath = $uploadDir . $newFileName;

        if (!move_uploaded_file($tmpName, $targetFilePath)) {
            throw new Exception("Failed to upload file: $docName.");
        }

        $stmt = $conn->prepare("INSERT INTO documents (application_id, File_name, document_type) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $application_id, $newFileName, $docName);

        if (!$stmt->execute()) {
            throw new Exception("Document Insert Error for $docName: " . $stmt->error);
        }
        $stmt->close();
    }

    // --- Success ---
    mysqli_commit($conn);
    echo "
    <!DOCTYPE html>
    <html lang='en'>
    <head>
        <meta charset='UTF-8'>
        <title>Application Submitted</title>
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    </head>
    <body>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Application Submitted!',
                text: 'Your scholarship application has been successfully submitted.',
                confirmButtonText: 'OK',
                confirmButtonColor: '#3085d6'
            }).then(() => {
                window.location = '/';
            });
        </script>
    </body>
    </html>";
} catch (Exception $e) {
    mysqli_rollback($conn);
    echo "<script>alert('Error: " . addslashes($e->getMessage()) . "'); window.history.back();</script>";
}

mysqli_close($conn);
