<?php
include 'includes/lock.php';
include '../includes/config.php';

$isHeadAdmin = $_SESSION['is_head_admin'] ?? false;
$sessionCampusId = $_SESSION['campus_id'] ?? null;

// Get filter params (from dropdowns)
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

$query = "SELECT * FROM pending_applications_view WHERE 1=1";

if ($scholar_id) {
    $query .= " AND Scholarship_id = " . intval($scholar_id);
}


// Only allow filtering by campus if head admin
if ($isHeadAdmin && $campus_id) {
    $query .= " AND Campus_ID = " . intval($campus_id);
} elseif (!$isHeadAdmin && $sessionCampusId) {
    $query .= " AND Campus_ID = " . intval($sessionCampusId);
}

if ($dept_id) {
    $query .= " AND Department_ID = " . intval($dept_id);
}
if ($program_id) {
    $query .= " AND Program_ID = " . intval($program_id);
}
$result = mysqli_query($conn, $query);
if (!$result) {
    die("Query Error: " . mysqli_error($conn));
}
// Category filter (Academic / Non-Academic)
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

partials("layouts/private-head");
partials("layouts/admin/nav");
partials("layouts/admin/sidebar");
?>
<?php if (isset($_GET['status'])): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let message = <?= json_encode($_GET['status']) ?>;
            let icon = 'info';

            if (message.includes('success')) icon = 'success';
            else if (message.includes('error')) icon = 'error';
            else icon = 'warning';

            Swal.fire({
                title: message,
                icon: icon,
                confirmButtonText: 'OK'
            }).then(() => {
                window.location.href = 'applications.php';
            });
        });
    </script>
<?php endif; ?>

<div id="layoutSidenav_content">
    <main class="container-fluid px-4 mt-4">

        <?php if (isset($_GET['status'])): ?>
            <div class="alert alert-info">
                <?php
                switch ($_GET['status']) {
                    case 'success':
                        echo "Application status updated successfully.";
                        break;
                    case 'error':
                        echo "An error occurred while updating.";
                        break;
                    case 'invalid':
                        echo "Invalid request.";
                        break;
                }
                ?>
            </div>
        <?php endif; ?>

        <div class="card mb-4">
            <div class="card-header fw-bold">
                <h5 class="mb-0 fw-bold">
                    <i class="fas fa-table me-1 fw-bold"></i>
                    Pending Application Records
                </h5>
            </div>
            <div class="card-body">
                <div class="mb-4">
                    <form method="GET" class="row g-3">
                        <!-- Scholarship Type -->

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

                            <?php if ($result && $row = mysqli_fetch_assoc($result)): ?>
                                <?php if (!$isHeadAdmin): ?>
                                    <th>Action</th>
                                <?php endif ?>
                                <?php foreach ($row as $column => $value): ?>

                                    <?php
                                    if (
                                        (stripos($column, 'id') === false || strtolower($column) === 'id_number') &&
                                        strtolower($column) !== 'scholarship_type'
                                    ): ?>
                                        <th><?= htmlspecialchars($column) ?></th>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                                <?php mysqli_data_seek($result, 0); ?>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr>
                            <?php if ($result && $row = mysqli_fetch_assoc($result)): ?>
                                <?php if (!$isHeadAdmin): ?>
                                    <th>Action</th>
                                <?php endif ?>
                                <?php foreach ($row as $column => $value): ?>
                                    <?php
                                    if (
                                        (stripos($column, 'id') === false || strtolower($column) === 'id_number') &&
                                        strtolower($column) !== 'scholarship_type'
                                    ): ?>
                                        <th><?= htmlspecialchars($column) ?></th>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                                <?php mysqli_data_seek($result, 0); ?>
                            <?php endif; ?>
                        </tr>
                    </tfoot>
                    <tbody>
                        <?php if (mysqli_num_rows($result) > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                <tr id="row-<?= $row['Application_ID'] ?>">
                                    <?php if (!$isHeadAdmin): ?>
                                        <td>
                                            <div class="dropdown">
                                                <button class="btn btn-primary btn-sm dropdown-toggle" type="button" id="actionDropdown<?= $row['Application_ID'] ?>" data-bs-toggle="dropdown" aria-expanded="false">
                                                    Actions
                                                </button>
                                                <ul class="dropdown-menu" aria-labelledby="actionDropdown<?= $row['Application_ID'] ?>">
                                                    <li>
                                                        <a class="dropdown-item" href="javascript:void(0);" onclick="handleAction(<?= $row['Application_ID'] ?>, 'approve')">
                                                            <i class="fas fa-check text-success me-2"></i> Approve
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item" href="javascript:void(0);" onclick="handleAction(<?= $row['Application_ID'] ?>, 'reject')">
                                                            <i class="fas fa-times text-danger me-2"></i> Reject
                                                        </a>
                                                    </li>
                                                </ul>

                                            </div>
                                        </td>
                                    <?php endif; ?>

                                    <?php foreach ($row as $column => $value): ?>
                                        <?php
                                        if (
                                            (stripos($column, 'id') === false || strtolower($column) === 'id_number') &&
                                            strtolower($column) !== 'scholarship_type'
                                        ):
                                        ?>
                                            <?php if (strtolower($column) === 'documents'): ?>
                                                <td>
                                                    <?php if (!empty($value)): ?>
                                                        <button type="button"
                                                            class="btn btn-primary btn-sm"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#documentModal"
                                                            data-doc-urls="<?= htmlspecialchars($value) ?>">
                                                            View Documents
                                                        </button>
                                                    <?php else: ?>
                                                        <span class="text-muted">No file</span>
                                                    <?php endif; ?>
                                                </td>
                                            <?php else: ?>
                                                <td><?= htmlspecialchars($value) ?></td>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="100%">No records found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>

            </div>
        </div>

        <!-- Document Preview Modal -->
        <div class="modal fade" id="documentModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Documents</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body" id="documentList"></div>
                </div>
            </div>
        </div>


        <!-- Reject Remark Modal -->
        <div class="modal fade" id="rejectRemarkModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form id="rejectRemarkForm">
                        <div class="modal-header">
                            <h5 class="modal-title">Reject Application</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" id="rejectApplicationId" name="application_id">
                            <div class="mb-3">
                                <label for="remark" class="form-label">Remark / Reason</label>
                                <textarea class="form-control" id="remark" name="remark" rows="3" required></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-danger">Reject</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>



    </main>
</div>


<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    function handleAction(applicationId, action) {
        if (action === 'approve') {
            // ✅ Approval still works directly
            Swal.fire({
                title: "Approve Application",
                text: "Are you sure you want to approve this application?",
                icon: "question",
                showCancelButton: true,
                confirmButtonColor: "#28a745",
                confirmButtonText: "Approve",
                cancelButtonText: "Cancel"
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch('../admin/includes/process_application.php', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/x-www-form-urlencoded'
                            },
                            body: new URLSearchParams({
                                application_id: applicationId,
                                action: "approve"
                            })
                        })
                        .then(res => res.text())
                        .then(text => {
                            if (text.trim() === "success") {
                                Swal.fire("Approved!", "Application has been approved successfully.", "success")
                                    .then(() => location.reload());
                            } else {
                                throw new Error(text);
                            }
                        })
                        .catch(() => Swal.fire("Error!", "Failed to approve application.", "error"));
                }
            });
        } else if (action === 'reject') {
            // ✅ Open remark modal instead of rejecting immediately
            document.getElementById('rejectApplicationId').value = applicationId;
            document.getElementById('remark').value = "";
            new bootstrap.Modal(document.getElementById('rejectRemarkModal')).show();
        }
    }

    document.getElementById('rejectRemarkForm').addEventListener('submit', function(e) {
        e.preventDefault();

        const applicationId = document.getElementById('rejectApplicationId').value;
        const remark = document.getElementById('remark').value;

        fetch('../admin/includes/process_application.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: new URLSearchParams({
                    application_id: applicationId,
                    action: "reject",
                    remark: remark
                })
            })
            .then(res => res.text())
            .then(text => {
                if (text.trim() === "success") {
                    Swal.fire("Rejected!", "Application has been rejected with a remark.", "success")
                        .then(() => location.reload());
                } else {
                    throw new Error(text);
                }
            })
            .catch(() => Swal.fire("Error!", "Failed to reject application.", "error"));
    });
</script>




<script>
    document.addEventListener('DOMContentLoaded', function() {
        const docModal = document.getElementById('documentModal');
        docModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const docUrls = button.getAttribute('data-doc-urls');
            const listContainer = document.getElementById('documentList');
            listContainer.innerHTML = '';

            if (!docUrls) {
                listContainer.textContent = 'No documents found.';
                return;
            }

            docUrls.split(',').map(f => f.trim()).forEach(filePath => {
                const ext = filePath.split('.').pop().toLowerCase();

                // Make sure we point to the correct path outside /admin/
                const fullPath = '../' + filePath;

                if (['jpg', 'jpeg', 'png', 'gif'].includes(ext)) {
                    listContainer.innerHTML += `
                    <div class="mb-3">
                        <a href="${fullPath}" target="_blank">${filePath}</a><br>
                        <img src="${fullPath}" class="img-fluid border p-1">
                    </div>`;
                } else if (ext === 'pdf') {
                    listContainer.innerHTML += `
                    <div class="mb-3">
                        <a href="${fullPath}" target="_blank">${filePath}</a><br>
                        <embed src="${fullPath}" type="application/pdf" width="100%" height="400px">
                    </div>`;
                } else {
                    listContainer.innerHTML += `
                    <div class="mb-3">
                        <a href="${fullPath}" target="_blank">${filePath}</a>
                    </div>`;
                }
            });
        });
    });
</script>








<script src="js/scripts.js"></script>
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"></script>
<script src="js/datatables-simple-demo.js"></script>
<script>
    window.addEventListener('DOMContentLoaded', () => {
        new simpleDatatables.DataTable("#datatablesSimple");
    });
</script>
</body>

</html>