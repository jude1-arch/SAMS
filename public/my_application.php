<?php
include 'includes/lock.php';
include 'includes/config.php';
partials("layouts/public-head", ["title" => "My Applications"]);
include('includes/user-header.php');

$account_id = $_SESSION['account_id'] ?? 0;

$sql = "
    SELECT ap.ID_Number,
           CONCAT(ap.First_name, ' ', ap.Middle_name, ' ', ap.Last_name) AS Full_Name,
           a.Application_Status,
           a.IsRenewal,
           a.Remark,
           a.Date_Submitted,
           a.ID AS Application_ID,
           setg.Semester,
           setg.Start_year,
           setg.End_year,
           CONCAT(setg.Start_year, '-', setg.End_year) AS School_Year,
           s.*
    FROM applications a
    JOIN applicants ap ON a.Applicant_id = ap.ID
    JOIN scholarships s ON a.Scholarship_id = s.ID
    LEFT JOIN settings setg ON a.Setting_id = setg.ID
    WHERE ap.Account_id = ?
    ORDER BY a.Date_Submitted DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $account_id);
$stmt->execute();
$result = $stmt->get_result();

$query = "SELECT Semester, Start_year, End_year FROM settings WHERE Status = 'Active'";
$stmt = $conn->prepare($query);
$stmt->execute();
$settingsResult = $stmt->get_result();
$activeSettings = $settingsResult->fetch_assoc();

$renewalIds = [];
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="bootstrap-5.3.2-dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="bootstrap-5.3.2-dist/js/bootstrap.bundle.min.js"></script>
    <style>
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        main {
            flex: 1;
        }

        footer {
            background: #f8f9fa;
            border-top: 1px solid #ddd;
            padding: 15px 0;
            text-align: center;
        }

        .card {
            border-radius: 15px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .card-title {
            color: brown;
        }
    </style>
</head>

<body class="bg-light">

    <main>
        <div class="container py-5">
            <h3 class="mb-4 text-center" style="color: brown;">📌 My Scholarship Applications</h3>
            <div class="row">
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <?php
                        if ($row['Renewable'] == 1) {
                            if (isset($renewalIds[$row['ID']])) {
                                if ($row['Application_ID'] > $renewalIds[$row['ID']]) {
                                    $renewalIds[$row['ID']] = $row['Application_ID'];
                                }
                            } else {
                                $renewalIds[$row['ID']] = $row['Application_ID'];
                            }
                        }
                        ?>
                        <div class="col-md-4 mb-4">
                            <div class="card shadow-sm h-100">
                                <!-- Banner with Semester + School Year -->
                                <div class="card-header text-white text-center"
                                    style="background-color: brown; border-top-left-radius: 15px; border-top-right-radius: 15px;">
                                    <strong>
                                        <?= htmlspecialchars($row['Semester'] ?? 'N/A') ?> Semester -
                                        <?= htmlspecialchars($row['School_Year'] ?? 'N/A') ?>
                                    </strong>
                                </div>

                                <div class="card-body">
                                    <h5 class="card-title fw-bold">
                                        🎓 <?= htmlspecialchars($row['Scholarship_type']) ?>
                                    </h5>

                                    <p class="mb-1"><strong>ID Number:</strong> <?= htmlspecialchars($row['ID_Number']) ?></p>
                                    <p class="mb-1"><strong>Name:</strong> <?= htmlspecialchars($row['Full_Name']) ?></p>
                                    <p class="mb-1"><strong>Submitted:</strong> <?= date("M d, Y", strtotime($row['Date_Submitted'])) ?></p>
                                    <p class="mb-1"><strong>Applciation Type:</strong> <span class="badge text-bg-info"><?= $row['IsRenewal'] == 1 ? "Renewal" : "New" ?></span></p>

                                    <p class="mt-2 mb-2">
                                        <strong>Status:</strong>
                                        <?php if ($row['Application_Status'] == 'Pending'): ?>
                                            <span class="text-dark">⏳ Pending</span>
                                        <?php elseif ($row['Application_Status'] == 'Approved'): ?>
                                            <span class="badge text-success">✅ Approved</span>
                                        <?php else: ?>
                                            <span class="badge text-danger">❌ Rejected</span>
                                        <?php endif; ?>
                                    </p>
                                    <?php if (!empty($row['Remark'])): ?>
                                        <p>Remarks: <?= $row['Remark'] ?></p>
                                    <?php endif ?>

                                    <?php if ($row['Application_Status'] == 'Rejected' && !empty($row['Remark'])): ?>
                                        <div class="alert alert-danger p-2">
                                            <strong>Remark:</strong> <?= htmlspecialchars($row['Remark']) ?>
                                        </div>
                                    <?php endif; ?>
                                    <?php
                                    $implodedActiveSettings = implode("", [$activeSettings['Semester'], $activeSettings['Start_year'], $activeSettings['End_year']]);
                                    $implodedRowSemSY = implode("", [$row['Semester'], $row['Start_year'], $row['End_year']]);
                                    if (
                                        ($row['Application_Status'] == 'Approved' &&
                                            $row['Renewable'] == 1 &&
                                            $implodedActiveSettings !== $implodedRowSemSY &&
                                            in_array($row['Application_ID'], $renewalIds)
                                        )
                                    ): ?>
                                        <div class="d-grid pt-3 border border-top-5 border-bottom-0 border-start-0 border-end-0">
                                            <button
                                                class="btn btn-sm btn-primary"
                                                data-bs-toggle="modal" data-bs-target="#renewScholarshipModal"
                                                data-sid="<?= $row['ID'] ?>"
                                                data-stype="<?= $row['Type'] ?>"
                                                data-soffer="<?= $row['Offer_Type'] ?>"
                                                data-sname="<?= $row['Scholarship_type'] ?>"
                                                data-rdocs="<?= $row['required_document'] ?>">
                                                Renew
                                            </button>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="col-12">
                        <div class="alert alert-info text-center">
                            You have not submitted any scholarship applications yet.
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <?php include('includes/footer.php'); ?>
    <div class="modal fade" id="renewScholarshipModal" tabindex="-1" aria-labelledby="renewScholarshipModalLabel" aria-hidden="true" enctype="multipart/form-data">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Scholarship Renewal Application</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="alert alert-info p-2">
                    <small>Fields marked with are required.</small>
                </div>
                <div class="modal-body">
                    <div class="accordion" id="renewal-accordion">
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#renewal-personal-info" aria-expanded="true" aria-controls="renewal-personal-info">
                                    Personal Information&nbsp;&nbsp;&nbsp;<small class="text-warning">Click the show/hide</small>
                                </button>
                            </h2>
                            <div id="renewal-personal-info" class="accordion-collapse collapse" data-bs-parent="#renewal-accordion">
                                <div class="accordion-body">
                                    <!-- Personal Information -->
                                    <?php
                                    $account_id = $_SESSION['userid'] ?? 0;

                                    if ($account_id == 0) {
                                        die("Session expired or account not found. Please log in again.");
                                    }

                                    // Fetch the applicant record
                                    $applicant_q = mysqli_query($conn, "SELECT ap.*, d.Department_description, prog.Program_description FROM applicants ap
                                                            JOIN departments d ON d.ID = ap.Department_id
                                                            JOIN programs prog ON prog.ID = ap.Program_id
                                                            WHERE ap.Account_id = $account_id LIMIT 1
                                                        ");
                                    $applicant = mysqli_fetch_assoc($applicant_q) ?? [];
                                    ?>

                                    <div class="mb-3">
                                        <label class="form-label">ID Number</label>
                                        <div class="form-control bg-disabled"><?= htmlspecialchars($applicant['ID_Number']) ?></div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">First Name</label>
                                            <div class="form-control bg-disabled"><?= htmlspecialchars($applicant['First_name']) ?></div>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">Middle Name</label>
                                            <div class="form-control bg-disabled"><?= htmlspecialchars($applicant['Middle_name']) ?></div>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">Last Name</label>
                                            <div class="form-control bg-disabled"><?= htmlspecialchars($applicant['Last_name']) ?></div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">Year Level</label>
                                            <?php
                                            $year_levels = [1 => "1st Year", 2 => "2nd Year", 3 => "3rd Year", 4 => "4th Year"];
                                            ?>
                                            <div class="form-control bg-disabled"><?= $year_levels[htmlspecialchars($applicant['Year_level'])] ?></div>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">Sex</label>
                                            <div class="form-control bg-disabled"><?= htmlspecialchars($applicant['Sex']) ?></div>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">Birthdate</label>
                                            <div class="form-control bg-disabled"><?= htmlspecialchars($applicant['Birthdate']) ?></div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">Age</label>
                                            <div class="form-control bg-disabled"><?= htmlspecialchars($applicant['Age']) ?></div>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">Marital Status</label>
                                            <div class="form-control bg-disabled"><?= htmlspecialchars($applicant['Marital_Status']) ?></div>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">
                                                Religion
                                            </label>
                                            <div class="form-control bg-disabled"><?= htmlspecialchars($applicant['Religion']) ?></div>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Contact Number</label>
                                        <div class="form-control bg-disabled"><?= htmlspecialchars($applicant['Contact_number']) ?></div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Citizenship</label>
                                        <div class="form-control bg-disabled"><?= htmlspecialchars($applicant['Citizenship']) ?></div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">
                                            Sibling Order
                                        </label>
                                        <div class="form-control bg-disabled"><?= htmlspecialchars($applicant['Sibling_order']) ?></div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Indigenous Affiliation</label>
                                        <div class="form-control bg-disabled"><?= htmlspecialchars($applicant['Indigenous_Affiliation']) ?></div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">
                                            Monthly Income of Parents
                                        </label>
                                        <div class="form-control bg-disabled"><?= htmlspecialchars($applicant['MonthlyIncome_Parents']) ?></div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Address</label>
                                        <div class="form-control bg-disabled"><?= htmlspecialchars($applicant['Address']) ?></div>
                                    </div>
                                    <!-- Campus, Department, Program -->
                                    <h5>Academic Information</h5>
                                    <?php
                                    $account_id = $_SESSION['account_id'];
                                    $campus_q = mysqli_query($conn, "SELECT c.ID, c.Campus FROM accounts a JOIN campuses c ON a.Campus_ID = c.ID WHERE a.ID = $account_id");
                                    $campus_info = mysqli_fetch_assoc($campus_q);
                                    ?>
                                    <input type="hidden" name="campus_id" value="<?= $campus_info['ID'] ?>">
                                    <div class="mb-3">
                                        <label class="form-label">Campus</label>
                                        <div class="form-control bg-disabled"><?= htmlspecialchars($campus_info['Campus']) ?></div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Department</label>
                                        <div class="form-control bg-disabled"><?= htmlspecialchars($applicant['Department_description']) ?></div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Program</label>
                                        <div class="form-control bg-disabled"><?= htmlspecialchars($applicant['Program_description']) ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <h5 class="accordion-header mt-3">
                        Scholarship Information
                    </h5>
                    <div class="row mb-3 mt-2">
                        <div class="col-md-6 mb-2">
                            <label class="form-label fw-bold">Category</label>
                            <div id="r-category" class="form-control bg-disabled"></div>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label fw-bold">Type</label>
                            <div id="r-type" class="form-control bg-disabled"></div>
                        </div>
                        <div class="col-md-12 mb-2">
                            <label class="form-label fw-bold">Scholarship Name</label>
                            <div id="r-sname" class="form-control bg-disabled"></div>
                        </div>
                    </div>
                    <form id="renewScholarshipForm" method="post" enctype="multipart/form-data">
                        <!-- Dynamic Document Uploads -->
                        <label class="form-label fw-bold">Requirements</label>
                        <div id="required_documents">

                        </div>
                        <button name="btnApply" type="submit" class="btn btn-success">Submit Application</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
<script src="<?= BASE_URL ?>/assets/js/scholarship.js" type="text/javascript"></script>

</html>