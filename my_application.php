<?php
include 'includes/lock.php'; 
include 'includes/config.php';
include('includes/user-header.php');

$account_id = $_SESSION['account_id'] ?? 0;

$sql = "
    SELECT ap.ID_Number,
           CONCAT(ap.First_name, ' ', ap.Middle_name, ' ', ap.Last_name) AS Full_Name,
           s.Scholarship_type,
           a.Application_Status,
           a.Remark,
           a.Date_Submitted,
           a.ID AS Application_ID,
           setg.Semester,
           CONCAT(setg.Start_year, '-', setg.End_year) AS School_Year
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
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="bootstrap-5.3.2-dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="bootstrap-5.3.2-dist/js/bootstrap.bundle.min.js"></script>
    <title>My Applications</title>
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
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 18px rgba(0,0,0,0.15);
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
                <?php while($row = $result->fetch_assoc()): ?>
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

                                <p class="mt-2 mb-2">
                                    <strong>Status:</strong>
                                    <?php if ($row['Application_Status'] == 'Pending'): ?>
                                        <span class="badge bg-warning text-dark">⏳ Pending</span>
                                    <?php elseif ($row['Application_Status'] == 'Approved'): ?>
                                        <span class="badge bg-success">✅ Approved</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">❌ Rejected</span>
                                    <?php endif; ?>
                                </p>

                                <?php if ($row['Application_Status'] == 'Rejected' && !empty($row['Remark'])): ?>
                                    <div class="alert alert-danger p-2">
                                        <strong>Remark:</strong> <?= htmlspecialchars($row['Remark']) ?>
                                    </div>
                                <?php endif; ?>

                                <?php if ($row['Application_Status'] == 'Renewal'): ?>
                                    <a href="renew_application.php?app_id=<?= $row['Application_ID'] ?>" 
                                    class="btn btn-sm text-light" style="background-color: brown;">
                                        🔄 Renew
                                    </a>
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

</body>
</html>
