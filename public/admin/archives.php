<?php
include 'includes/lock.php';
include '../includes/config.php';

$isHeadAdmin = $_SESSION['is_head_admin'] ?? false;
$sessionCampusId = $_SESSION['campus_id'] ?? null;

$scholar_id = $_GET['scholar_id'] ?? null;
$campus_id = $_GET['campus_id'] ?? null;
$dept_id = $_GET['department_id'] ?? null;
$program_id = $_GET['program_id'] ?? null;

$scholarship_type = '';
if ($scholar_id) {
    $stmt = $conn->prepare("SELECT Scholarship_type FROM scholarships WHERE ID = ?");
    $stmt->bind_param("i", $scholar_id);
    $stmt->execute();
    $result_type = $stmt->get_result();
    if ($row = $result_type->fetch_assoc()) {
        $scholarship_type = $row['Scholarship_type'];
    }
    $stmt->close();
}

$query = "SELECT * FROM Rejected_applications_view WHERE 1=1";

if (!empty($scholar_id)) {
    $query .= " AND Scholarship_id = " . intval($scholar_id);
}
if ($isHeadAdmin && !empty($campus_id)) {
    $query .= " AND Campus_ID = " . intval($campus_id);
} elseif (!$isHeadAdmin && $sessionCampusId) {
    $query .= " AND Campus_ID = " . intval($sessionCampusId);
}

if (!empty($dept_id)) {
    $query .= " AND Department_ID = " . intval($dept_id);
}
if (!empty($program_id)) {
    $query .= " AND Program_ID = " . intval($program_id);
}

$result = mysqli_query($conn, $query);
if (!empty($_GET['category'])) {
    $category = mysqli_real_escape_string($conn, $_GET['category']);
    $query .= " AND Category = '$category'";
}

// Type filter (Public / Private)
if (!empty($_GET['type'])) {
    $type = mysqli_real_escape_string($conn, $_GET['type']);
    $query .= " AND Offer = '$type'";
}


$result = mysqli_query($conn, $query);
if (!$result) {
    die("Query Error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Scholars - Admin Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link href="css/styles.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>
<body>
<?php 
    include('includes/header.php');
    include('includes/sidebar.php');
?>
<div id="layoutSidenav_content">
    <main class="container-fluid px-4 mt-4">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                   <h5 class="mb-0 fw-bold">
                            <i class="fas fa-table me-1 fw-bold"></i>
                            Archive (Rejected Applications)
                            </h5>
                </div>
                <?php if (!$isHeadAdmin): ?>
                <form id="deleteForm" method="POST" action="includes/process_delete_archives.php">
                    <input type="hidden" name="scholarship_type" value="<?= htmlspecialchars($scholarship_type) ?>">
                    <button type="submit" class="btn btn-danger btn-sm mb-3" id="deleteSelectedBtn" disabled>
                        <i class="fas fa-trash"></i> Delete Selected
                    </button>
                </form>
                <?php endif; ?>
            </div>

            <div class="card-body">
               <div class="mb-4">
    <form method="GET" class="row g-3">
        <!-- Scholarship Type -->
        <!-- Scholarship Filter (dynamic based on Category & Type) -->

<!-- Category Filter -->
<div class="col-md-2">
    <label for="category" class="form-label fw-bold">Category</label>
    <select name="category" class="form-select" onchange="this.form.submit()">
        <option value="">All Categories</option>
        <option value="Academic" <?= (isset($_GET['category']) && $_GET['category'] == 'Academic') ? 'selected' : '' ?>>Academic</option>
        <option value="Non-Academic" <?= (isset($_GET['category']) && $_GET['category'] == 'Non-Academic') ? 'selected' : '' ?>>Non-Academic</option>
    </select>
</div>

<!-- Type Filter -->
<div class="col-md-2">
    <label for="type" class="form-label fw-bold">Type</label>
    <select name="type" class="form-select" onchange="this.form.submit()">
        <option value="">All Types</option>
        <option value="Public" <?= (isset($_GET['type']) && $_GET['type'] == 'Public') ? 'selected' : '' ?>>Public</option>
        <option value="Private" <?= (isset($_GET['type']) && $_GET['type'] == 'Private') ? 'selected' : '' ?>>Private</option>
    </select>
</div>


        <!-- Campus -->
        <?php if ($isHeadAdmin): ?>
        <div class="col-md-2">
            <label for="campus_id" class="form-label fw-bold">Campus</label>
            <select name="campus_id" class="form-select" onchange="this.form.submit()">
                <option value="">All Campuses</option>
                <?php
                $res_campus = mysqli_query($conn, "SELECT ID, Campus FROM campuses");
                while ($c = mysqli_fetch_assoc($res_campus)) {
                    $selected = (isset($_GET['campus_id']) && $_GET['campus_id'] == $c['ID']) ? 'selected' : '';
                    echo "<option value='{$c['ID']}' $selected>{$c['Campus']}</option>";
                }
                ?>
            </select>
        </div>
        <?php endif; ?>

        <!-- Department -->
        <div class="col-md-2">
            <label for="department_id" class="form-label fw-bold">Department</label>
            <select name="department_id" class="form-select" onchange="this.form.submit()">
                <option value="">All Departments</option>
                <?php
                $query_dept = "SELECT ID, Department_code FROM departments";
                if ($isHeadAdmin && !empty($_GET['campus_id'])) {
                    $query_dept .= " WHERE campus_id = '" . mysqli_real_escape_string($conn, $_GET['campus_id']) . "'";
                } elseif (!$isHeadAdmin && $sessionCampusId) {
                    $query_dept .= " WHERE campus_id = '" . mysqli_real_escape_string($conn, $sessionCampusId) . "'";
                }
                $res_dept = mysqli_query($conn, $query_dept);
                while ($d = mysqli_fetch_assoc($res_dept)) {
                    $selected = (isset($_GET['department_id']) && $_GET['department_id'] == $d['ID']) ? 'selected' : '';
                    echo "<option value='{$d['ID']}' $selected>{$d['Department_code']}</option>";
                }
                ?>
            </select>
        </div>

        <!-- Program -->
        <div class="col-md-2">
            <label for="program_id" class="form-label fw-bold">Program</label>
            <select name="program_id" class="form-select" onchange="this.form.submit()">
                <option value="">All Programs</option>
                <?php
                $query_prog = "SELECT ID, Program_code FROM programs";
                if (!empty($_GET['department_id'])) {
                    $query_prog .= " WHERE Department_id = '" . mysqli_real_escape_string($conn, $_GET['department_id']) . "'";
                } elseif ($isHeadAdmin && !empty($_GET['campus_id'])) {
                    $query_prog .= " WHERE Department_id IN (SELECT ID FROM departments WHERE campus_id = '" . mysqli_real_escape_string($conn, $_GET['campus_id']) . "')";
                } elseif (!$isHeadAdmin && $sessionCampusId) {
                    $query_prog .= " WHERE Department_id IN (SELECT ID FROM departments WHERE campus_id = '" . mysqli_real_escape_string($conn, $sessionCampusId) . "')";
                }
                $res_prog = mysqli_query($conn, $query_prog);
                while ($p = mysqli_fetch_assoc($res_prog)) {
                    $selected = (isset($_GET['program_id']) && $_GET['program_id'] == $p['ID']) ? 'selected' : '';
                    echo "<option value='{$p['ID']}' $selected>{$p['Program_code']}</option>";
                }
                ?>
            </select>
        </div>
        <div class="row">
            <div class="col-md-2">
    <label for="scholar_id" class="form-label fw-bold">Scholarship</label>
    <select name="scholar_id" class="form-select" onchange="this.form.submit()">
        <option value="">All Scholarships</option>
        <?php
        $sql = "SELECT id, Scholarship_type FROM scholarships WHERE status='Active'";
        
        $filters = [];
        // Filter by selected Category
        if (!empty($_GET['category'])) {
            $category = mysqli_real_escape_string($conn, $_GET['category']);
            $filters[] = "Type = '$category'";
        }
        // Filter by selected Type (Public/Private)
        if (!empty($_GET['type'])) {
            $offer = mysqli_real_escape_string($conn, $_GET['type']);
            $filters[] = "Offer_Type = '$offer'";
        }
        if ($filters) {
            $sql .= " AND " . implode(" AND ", $filters);
        }

        $res_scholar = mysqli_query($conn, $sql);
        while ($s = mysqli_fetch_assoc($res_scholar)) {
            $selected = (isset($_GET['scholar_id']) && $_GET['scholar_id'] == $s['id']) ? 'selected' : '';
            echo "<option value='{$s['id']}' $selected>{$s['Scholarship_type']}</option>";
        }
        ?>
    </select>
</div>

        </div>
    </form>
</div>

                <table id="datatablesSimple" class="table table-bordered">
                    <thead>
                        <tr>
                               <?php if (!$isHeadAdmin): ?>
                                    <th>
                                        <div onclick="event.stopPropagation();">
                                            <input type="checkbox" id="selectAll" style="margin-left: 10px; transform: scale(1.2);">
                                        </div>
                                    </th>
                                    <?php endif; ?>
                            <?php if ($result && $row = mysqli_fetch_assoc($result)): ?>
                                <?php foreach ($row as $column => $value): ?>
                                    <?php if ((stripos($column, 'id') === false) || strtolower($column) === 'id_number'): ?>
                                        <th><?= htmlspecialchars($column) ?></th>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                                <?php mysqli_data_seek($result, 0); ?>
                            <?php else: ?>
                                <th>No scholars found.</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr>
                            <?php if (!$isHeadAdmin): ?>
                            <th></th>
                            <?php endif; ?>
                            <?php if ($result && mysqli_num_rows($result) > 0): ?>
                                <?php $row = mysqli_fetch_assoc($result); ?>
                                <?php foreach ($row as $column => $value): ?>
                                    <?php if ((stripos($column, 'id') === false) || strtolower($column) === 'id_number'): ?>
                                        <th><?= htmlspecialchars($column) ?></th>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                                <?php mysqli_data_seek($result, 0); ?>
                            <?php endif; ?>
                        </tr>
                    </tfoot>
                    <tbody>
                        <?php if ($result && mysqli_num_rows($result) > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <?php if (!$isHeadAdmin): ?>
                                        <td>
                                            <input type="checkbox" name="delete_ids[]" value="<?= htmlspecialchars($row['Applicant_ID']) ?>"
                                                class="rowCheckbox" form="deleteForm" style="margin-left: 10px; transform: scale(1.2);">
                                        </td>
                                        <?php endif; ?>                                    
                                    <?php foreach ($row as $column => $value): ?>
                                        <?php if ((stripos($column, 'id') === false) || strtolower($column) === 'id_number'): ?>
                                            <td><?= htmlspecialchars($value) ?></td>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="100%">No scholars found for this filter.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>


<script>
window.addEventListener('DOMContentLoaded', () => {
    const datatable = new simpleDatatables.DataTable("#datatablesSimple");

    // Run your checkbox logic after DataTable is fully loaded
    datatable.on("datatable.init", () => {
        setupCheckboxes(); // your custom logic
    });

    function setupCheckboxes() {
        const checkboxes = document.querySelectorAll('.rowCheckbox');
        const selectAllCheckbox = document.getElementById('selectAll');
        const deleteBtn = document.getElementById('deleteSelectedBtn');
        const deleteForm = document.getElementById('deleteForm');

        // Re-check saved selections
        let saved = JSON.parse(localStorage.getItem('selectedApplicants') || '[]');
        checkboxes.forEach(cb => {
            if (saved.includes(cb.value)) cb.checked = true;
        });

        updateStates();

        function updateStates() {
            const checkedCount = Array.from(checkboxes).filter(cb => cb.checked).length;
            const total = checkboxes.length;
            selectAllCheckbox.checked = checkedCount === total;
            selectAllCheckbox.indeterminate = checkedCount > 0 && checkedCount < total;
            deleteBtn.disabled = checkedCount === 0;
        }

        function saveToStorage() {
            const selected = Array.from(checkboxes).filter(cb => cb.checked).map(cb => cb.value);
            localStorage.setItem('selectedApplicants', JSON.stringify(selected));
        }

        checkboxes.forEach(cb => {
            cb.addEventListener('change', () => {
                updateStates();
                saveToStorage();
            });
        });

        selectAllCheckbox.addEventListener('change', () => {
            checkboxes.forEach(cb => cb.checked = selectAllCheckbox.checked);
            updateStates();
            saveToStorage();
        });

        deleteForm.addEventListener('submit', () => {
            localStorage.removeItem('selectedApplicants');
        });
    }
});
</script>


<script>
document.getElementById('deleteForm').addEventListener('submit', function (e) {
    e.preventDefault(); // Prevent actual form submission

    Swal.fire({
        title: 'Are you sure?',
        text: "This action will permanently delete the selected records!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete them!'
    }).then((result) => {
        if (result.isConfirmed) {
            e.target.submit(); // Proceed with form submission
        }
    });
});
</script>





<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/scripts.js"></script>
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"></script>
<script src="js/datatables-simple-demo.js"></script>
<script>
    window.addEventListener('DOMContentLoaded', () => {
        const datatable = new simpleDatatables.DataTable("#datatablesSimple");
    });
</script>


</body>
</html>
