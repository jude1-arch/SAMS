<?php
include('includes/lock.php');
include('includes/config.php');

// Get scholarship ID safely
$scholarship_id = isset($_GET['scholarship_id']) ? (int)$_GET['scholarship_id'] : 0;
if ($scholarship_id <= 0) die("Invalid scholarship ID.");

// Fetch scholarship info
$sql = mysqli_query($conn, "SELECT * FROM scholarships WHERE ID=$scholarship_id");
if (!$sql) die("Query error: " . mysqli_error($conn));

$row = mysqli_fetch_assoc($sql);
if (!$row) die("Scholarship not found.");

// Normalize keys to lowercase and trim
$row = array_change_key_case(array_map('trim', $row), CASE_LOWER);

// Now you can safely access keys in lowercase
$scholarship_type = $row['scholarship_type'] ?? '';
$deadline = $row['deadline'] ?? '';
$description = $row['scholarship_description'] ?? '';
$details = $row['details'] ?? '';
$amount = $row['amount'] ?? 0;
$sponsor = $row['sponsor'] ?? '';

$user_id = $_SESSION['userid'];
$user_email = $_SESSION['email'] ?? '';  // Adjust if your session uses another key

// Get active setting ID (semester, SY)
$setting_res = mysqli_query($conn, "SELECT id FROM settings WHERE status='Active' LIMIT 1");
$setting = mysqli_fetch_assoc($setting_res);
$setting_id = $setting['id'] ?? 0;

// Get campuses
$campuses = mysqli_query($conn, "SELECT ID, Campus FROM campuses ORDER BY Campus");

// Get departments — to be filtered by campus via JS
$departments = mysqli_query($conn, "SELECT ID, Department_description, Campus_id FROM departments ORDER BY Department_description");

// Get programs — to be filtered by department via JS
$programs = mysqli_query($conn, "SELECT ID, Program_description, Department_id FROM programs ORDER BY Program_description");

// Get required documents from scholarships table
$scholarship_res = mysqli_query($conn, "SELECT required_document FROM scholarships WHERE id = $scholarship_id");
$scholarship = mysqli_fetch_assoc($scholarship_res);
$documents = [];

if (!empty($scholarship['required_document'])) {
    $documents = array_map('trim', explode(',', $scholarship['required_document']));
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="bootstrap-5.3.2-dist/css/bootstrap.min.css" rel="stylesheet">
<script src="bootstrap-5.3.2-dist/js/bootstrap.bundle.min.js"></script>
<title>Scholarship Detail</title>
</head>
<body>
<?php include('includes/user-header.php'); ?>

<div class="container p-5">
    <div class="row mb-3">
        <div>
            <h1 class="text-center" style="color: brown"><?php echo htmlspecialchars($scholarship_type); ?></h1>
            <p class="lead text-center">Application Deadline: <?php echo htmlspecialchars($deadline); ?></p>
        </div>
    </div>

    <div class="row">
        <!-- Description -->
        <div class="col-md-6 mb-3">
            <div class="card h-100">
                <div class="card-title p-3" style="background-color: rgb(214,214,214);">
                    <h3>Description</h3>
                    <p class="text-muted">Educational funding for eligible students.</p>
                </div>
                <div class="card-body">
                    <p class="card-text"><?php echo htmlspecialchars($description); ?></p>
                </div>
            </div>
        </div>

        <!-- Eligibility -->
        <div class="col-md-6 mb-3">
            <div class="card h-100">
                <div class="card-title p-3" style="background-color: rgb(214,214,214);">
                    <h3>Eligibility</h3>
                    <p class="text-muted">Criteria for program participation.</p>
                </div>
                <div class="card-body">
                    <p class="card-text"><?php echo htmlspecialchars($details); ?></p>
                </div>
            </div>
        </div>

        <!-- Amount -->
        <div class="col-md-6 mb-3">
            <div class="card h-100">
                <div class="card-title p-3" style="background-color: rgb(214,214,214);">
                    <h3>Amount</h3>
                    <p class="text-muted">Financial support awarded to students.</p>
                </div>
                <div class="card-body">
                    <p class="card-text">₱<?php echo number_format($amount, 2); ?></p>
                </div>
            </div>
        </div>

        <!-- Sponsor -->
        <div class="col-md-6 mb-3">
            <div class="card h-100">
                <div class="card-title p-3" style="background-color: rgb(214,214,214);">
                    <h3>Sponsor Name</h3>
                    <p class="text-muted">Program sponsor's name or organization.</p>
                </div>
                <div class="card-body">
                    <p class="card-text"><?php echo htmlspecialchars($sponsor); ?></p>
                </div>
            </div>
        </div>

        <!-- Apply Button -->
        <div class="col-12 text-center mt-3">
            <a class="btn text-light" href="scholarships.php" style="background-color: brown;">Apply</a>
        </div>
    </div>
</div>


    
    <?php
		include('includes/footer.php');
	?>







    
</body>
</html>