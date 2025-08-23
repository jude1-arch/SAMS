<?php
include '../includes/config.php';
include 'includes/lock.php';

$account_id    = $_SESSION['account_id'] ?? 0;
$is_head_admin = $_SESSION['is_head_admin'] ?? false;
$campus_id     = $_SESSION['campus_id'] ?? null;

// Fetch Scholarships with optional filters
$type_filter   = $_GET['type_filter'] ?? '';
$offer_filter  = $_GET['offer_filter'] ?? '';
$campus_filter = $is_head_admin ? ($_GET['campus_filter'] ?? '') : $campus_id;

$query = "SELECT * FROM scholarships WHERE 1=1 ";

if (!$is_head_admin) {
    // Campus Admin: show Academic (read-only) + Non-Academic for their campus
    // Also include Uniwide (Campus_ID = 0)
    $query .= " AND (Type='Academic' OR (Type='Non-Academic' AND (Campus_ID = $campus_id OR Campus_ID is NULL))) ";
}

if (!empty($campus_filter)) {
    // Head Admin: selected campus should also show Uniwide (Campus_ID = 0)
    $query .= " AND (Campus_ID = " . intval($campus_filter) . " OR Campus_ID is NULL)";
}

if ($type_filter) {
    $query .= " AND Type='$type_filter' ";
}

if ($offer_filter) {
    $query .= " AND Offer_Type='$offer_filter' ";
}

$query .= " ORDER BY ID DESC";

$scholarships = mysqli_query($conn, $query);

$campuses = mysqli_query($conn, "SELECT ID, Campus FROM campuses ORDER BY Campus ASC");
$campus_map = [];
while ($campus = mysqli_fetch_assoc($campuses)) {
    $campus_map[$campus['ID']] = $campus['Campus'];
}


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Scholarship Masterlist</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="js/scripts.js"></script>
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="sb-nav-fixed">
<?php include 'includes/header.php'; include 'includes/sidebar.php'; ?>
<div id="layoutSidenav_content">
    <main class="container-fluid px-4 mt-4">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold"><i class="fas fa-graduation-cap me-1"></i> Manage Scholarships</h5>
            </div>
            <div class="card-body">
                <!-- Filters -->
                <div class="row mb-3">
                    <div class="col-md-2">
                        <label for="typeFilter" class="form-label fw-bold">Category</label>
                        <select id="typeFilter" class="form-select">
                            <option value="">All Types</option>
                            <option value="Academic" <?= $type_filter==='Academic'?'selected':'' ?>>Academic</option>
                            <option value="Non-Academic" <?= $type_filter==='Non-Academic'?'selected':'' ?>>Non-Academic</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="offerFilter" class="form-label fw-bold">Offer</label>
                        <select id="offerFilter" class="form-select">
                            <option value="">All Offers</option>
                            <option value="Public" <?= $offer_filter==='Public'?'selected':'' ?>>Public</option>
                            <option value="Private" <?= $offer_filter==='Private'?'selected':'' ?>>Private</option>
                        </select>
                    </div>
                    <div class="col-md-8 text-end">
                        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addScholarshipModal">
                            <i class="fas fa-plus-circle me-1"></i> Add Scholarship
                        </button>
                    </div>
                    <div class="row">

                      <?php if ($is_head_admin): ?>
                        <div class="col-md-2">
                        <label for="campusFilter" class="fw-bold">Filter by Campus:</label>
                        <select id="campusFilter" class="form-select w-auto d-inline-block">
                            <option value="">All Campuses</option>
                            <?php foreach($campus_map as $id => $name): ?>
                                <option value="<?= $id ?>" <?= ($campus_filter == $id) ? 'selected' : '' ?>><?= htmlspecialchars($name) ?></option>
                            <?php endforeach; ?>
                        </select>
                        </div>
                    <?php endif; ?>


                    </div>
                    
                </div>

                <table class="table table-bordered table-hover" id="scholarshipTable">
    <thead class="table-light text-center">
        <tr>
            <th>Type</th>
            <th>Scholarship Name</th>
            <th>Description</th>
            <th>Requirements</th>
            <th>Deadline</th>
            <th>Amount</th>
            <th>Sponsor</th>
            <th>Campus</th>
            <th>Offer</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody id="scholarshipBody">
        <?php while($row = mysqli_fetch_assoc($scholarships)): ?>
        <tr>
            <td><?= $row['Type'] ?></td>
            <td><?= htmlspecialchars($row['Scholarship_type'] ?? '-') ?></td>
            <td><?= htmlspecialchars($row['Scholarship_description'] ?? '-') ?></td>
            <td>
    <ul>
    <?php foreach(explode("\n", $row['required_document']) as $req): ?>
        <li><?= htmlspecialchars($req) ?></li>
    <?php endforeach; ?>
    </ul>
</td>

            <td><?= $row['Deadline'] ?></td>
            <td><?= number_format($row['Amount'],2) ?></td>
            <td><?= htmlspecialchars($row['Sponsor'] ?? '-') ?></td>
            <td><?= $row['Campus_ID'] ? ($campus_map[$row['Campus_ID']] ?? $row['Campus_ID']) : 'Uniwide' ?></td>

            <td><?= $row['Offer_Type'] ?></td>
            <td class="text-center">
    <?php if ($row['Status'] === 'Active'): ?>
        <span class="badge bg-success">Active</span>
    <?php else: ?>
        <span class="badge bg-secondary">Inactive</span>
    <?php endif; ?>
</td>

            <td class="text-center">
<?php if (($is_head_admin && $row['Type'] === 'Academic') || (!$is_head_admin && $row['Type'] === 'Non-Academic')): ?>

    <div class="btn-group">
        <button type="button" class="btn btn-sm btn-secondary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
            Actions
        </button>
        <ul class="dropdown-menu dropdown-menu-end">

            <!-- Edit -->
            <li>
                <a href="#" 
                   class="dropdown-item editBtn text-primary"
                   data-bs-toggle="modal" 
                   data-bs-target="#editScholarshipModal"
                   data-id="<?= $row['ID'] ?>"
                   data-type="<?= $row['Type'] ?>"
                   data-name="<?= htmlspecialchars($row['Scholarship_type'], ENT_QUOTES) ?>"
                   data-description="<?= htmlspecialchars($row['Scholarship_description'], ENT_QUOTES) ?>"
                   data-details="<?= htmlspecialchars($row['Details'], ENT_QUOTES) ?>"
                   data-deadline="<?= $row['Deadline'] ?>"
                   data-amount="<?= $row['Amount'] ?>"
                   data-sponsor="<?= htmlspecialchars($row['Sponsor'], ENT_QUOTES) ?>"
                   data-offer="<?= $row['Offer_Type'] ?>"
                   data-requirements="<?= htmlspecialchars($row['required_document'], ENT_QUOTES) ?>">
                   <i class="fas fa-edit me-2 text-primary"></i>Edit
                </a>
            </li>

            <!-- Activate/Deactivate -->
            <li>
                <?php if($row['Status'] === 'Active'): ?>
                    <a href="#" class="dropdown-item toggleStatusBtn" data-id="<?= $row['ID'] ?>" data-status="Deactivate">
                        <i class="fas fa-ban me-2"></i>Deactivate
                    </a>
                <?php else: ?>
                    <a href="#" class="dropdown-item toggleStatusBtn text-success" data-id="<?= $row['ID'] ?>" data-status="Activate">
                        <i class="fas fa-check me-2 text-success"></i>Activate
                    </a>
                <?php endif; ?>
            </li>

            <!-- Delete -->
            <li>
                <a href="#" class="dropdown-item delete-btn btn text-danger" data-id="<?= $row['ID'] ?>">
                    <i class="fas fa-trash-alt me-2 text-danger"></i>Delete
                </a>
            </li>

        </ul>
    </div>

<?php else: ?>
    <span class="text-muted">View Only</span>
<?php endif; ?>
</td>


        </tr>
        <?php endwhile; ?>
    </tbody>
</table>



            </div>
        </div>
    </main>
</div>

<!-- Add Scholarship Modal -->
<div class="modal fade" id="addScholarshipModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="includes/scholarship_process.php">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">+ Add Scholarship</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">

                    <!-- Scholarship Name -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Scholarship Name <span class="text-danger">*</span></label>
                        <input type="text" name="scholarship_type" class="form-control" placeholder="Enter scholarship name" required>
                    </div>

                    <!-- Type: Academic / Non-Academic -->
                   <div class="mb-3">
                        <label class="form-label fw-bold">Type <span class="text-danger">*</span></label>
                        <select name="type" id="editScholarshipType" class="form-select" required>
                            <?php if($is_head_admin): ?>
                                <option value="Academic">Academic</option>
                            <?php else: ?>
                                <option value="Academic">Academic</option>
                                <option value="Non-Academic">Non-Academic</option>
                            <?php endif; ?>
                        </select>
                    </div>

                    <!-- Description -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Description <span class="text-danger">*</span></label>
                        <input type="text" name="description" class="form-control" placeholder="Short description" required>
                    </div>

                    <!-- Details -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Details</label>
                        <textarea name="details" class="form-control" rows="3" placeholder="Additional details or notes"></textarea>
                    </div>

                   <div class="mb-3">
                        <label class="form-label fw-bold">Requirements <span class="text-danger">*</span></label>
                        <div id="requirementsContainer">
                            <div class="input-group mb-2 requirement-row">
                                <input type="text" name="required_document[]" class="form-control" placeholder="Enter requirement" required>
                                <button type="button" class="btn btn-danger removeRequirementBtn"><i class="fas fa-trash-alt"></i></button>
                            </div>
                        </div>
                        <button type="button" id="addRequirementBtn" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Add Requirement</button>
                        <small class="text-muted d-block mt-1">Click "Add Requirement" to insert more fields.</small>
                    </div>

                    <!-- Deadline -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Deadline <span class="text-danger">*</span></label>
                        <input type="date" name="deadline" class="form-control" required>
                    </div>

                    <!-- Amount -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Amount <span class="text-danger">*</span></label>
                        <input type="number" name="amount" class="form-control" step="0.01" placeholder="Enter amount in PHP" required>
                    </div>

                    <!-- Sponsor -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Sponsor <span class="text-danger">*</span></label>
                        <input type="text" name="sponsor" class="form-control" placeholder="Name of sponsor" required>
                    </div>

                    <!-- Offer Type -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Offer Type <span class="text-danger">*</span></label>
                        <select name="offer_type" class="form-select" required>
                            <option value="Public">Public</option>
                            <option value="Private">Private</option>
                        </select>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="submit" name="addScholarship" class="btn btn-success"><i class="fas fa-plus-circle me-1"></i> Add Scholarship</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="editScholarshipModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="includes/scholarship_edit_process.php">
            <input type="hidden" name="scholarship_id" id="editScholarshipId">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Scholarship</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <!-- Scholarship Name -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Scholarship Name <span class="text-danger">*</span></label>
                        <input type="text" name="scholarship_type" id="editScholarshipName" class="form-control" required>
                    </div>

                    <!-- Type -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Type <span class="text-danger">*</span></label>
                        <select name="type" id="editScholarshipType" class="form-select" required>
                            <?php if($is_head_admin): ?>
                                <option value="Academic">Academic</option>
                            <?php else: ?>
                                <option value="Academic">Academic</option>
                                <option value="Non-Academic">Non-Academic</option>
                            <?php endif; ?>
                        </select>
                    </div>

                    <!-- Description -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Description <span class="text-danger">*</span></label>
                        <input type="text" name="description" id="editScholarshipDescription" class="form-control" required>
                    </div>

                    <!-- Details -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Details</label>
                        <textarea name="details" id="editScholarshipDetails" class="form-control" rows="3"></textarea>
                    </div>

                    <!-- Requirements -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Requirements <span class="text-danger">*</span></label>
                        <div id="editRequirementsContainer"></div>
                        <button type="button" id="editAddRequirementBtn" class="btn btn-primary btn-sm mt-1"><i class="fas fa-plus"></i> Add Requirement</button>
                    </div>

                    <!-- Deadline -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Deadline <span class="text-danger">*</span></label>
                        <input type="date" name="deadline" id="editScholarshipDeadline" class="form-control" required>
                    </div>

                    <!-- Amount -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Amount <span class="text-danger">*</span></label>
                        <input type="number" name="amount" id="editScholarshipAmount" class="form-control" step="0.01" required>
                    </div>

                    <!-- Sponsor -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Sponsor <span class="text-danger">*</span></label>
                        <input type="text" name="sponsor" id="editScholarshipSponsor" class="form-control" required>
                    </div>

                    <!-- Offer Type -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Offer Type <span class="text-danger">*</span></label>
                        <select name="offer_type" id="editScholarshipOffer" class="form-select" required>
                            <option value="Public">Public</option>
                            <option value="Private">Private</option>
                        </select>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="submit" name="editScholarship" class="btn btn-success"><i class="fas fa-save me-1"></i> Save Changes</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </div>
        </form>
    </div>
</div>





<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    new simpleDatatables.DataTable("#scholarshipTable");

    const typeFilter = document.getElementById('typeFilter');
    const offerFilter = document.getElementById('offerFilter');
    const campusFilter = document.getElementById('campusFilter');

    function applyFilters() {
        const type = typeFilter.value;
        const offer = offerFilter.value;
        const campus = campusFilter ? campusFilter.value : '';
        window.location.href = `?type_filter=${type}&offer_filter=${offer}&campus_filter=${campus}`;
    }

    typeFilter.addEventListener('change', applyFilters);
    offerFilter.addEventListener('change', applyFilters);
    if (campusFilter) campusFilter.addEventListener('change', applyFilters);
});

</script>
<script>
   document.querySelectorAll('.deleteBtn').forEach(button=>{
        button.addEventListener('click', function(){
            const id = this.dataset.id;
            Swal.fire({
                title: 'Are you sure?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, delete it!'
            }).then((result)=>{
                if(result.isConfirmed){
                    window.location.href = 'scholarship_delete.php?id='+id;
                }
            });
        });
    });
    </script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const addBtn = document.getElementById('addRequirementBtn');
    const container = document.getElementById('requirementsContainer');

    addBtn.addEventListener('click', function() {
        // Create a new input row
        const row = document.createElement('div');
        row.classList.add('input-group', 'mb-2', 'requirement-row');
        row.innerHTML = `
            <input type="text" name="required_document[]" class="form-control" placeholder="Enter requirement" required>
            <button type="button" class="btn btn-danger removeRequirementBtn"><i class="fas fa-trash-alt"></i></button>
        `;
        container.appendChild(row);

        // Attach remove event
        row.querySelector('.removeRequirementBtn').addEventListener('click', function() {
            row.remove();
        });
    });

    // Attach remove for initial row
    container.querySelectorAll('.removeRequirementBtn').forEach(btn => {
        btn.addEventListener('click', function() {
            btn.closest('.requirement-row').remove();
        });
    });
});

const editModal = document.getElementById('editScholarshipModal');

editModal.addEventListener('show.bs.modal', function (event) {
    const button = event.relatedTarget; 
    const id = button.getAttribute('data-id');

    document.getElementById('editScholarshipId').value = id;
    document.getElementById('editScholarshipName').value = button.getAttribute('data-name');
    document.getElementById('editScholarshipType').value = button.getAttribute('data-type');
    document.getElementById('editScholarshipDescription').value = button.getAttribute('data-description');
    document.getElementById('editScholarshipDetails').value = button.getAttribute('data-details');
    document.getElementById('editScholarshipDeadline').value = button.getAttribute('data-deadline');
    document.getElementById('editScholarshipAmount').value = button.getAttribute('data-amount');
    document.getElementById('editScholarshipSponsor').value = button.getAttribute('data-sponsor');
    document.getElementById('editScholarshipOffer').value = button.getAttribute('data-offer');

    // Requirements
    const reqContainer = document.getElementById('editRequirementsContainer');
    reqContainer.innerHTML = '';
    const requirements = button.getAttribute('data-requirements').split("\n");
    requirements.forEach(req => {
        const row = document.createElement('div');
        row.classList.add('input-group', 'mb-2', 'requirement-row');
        row.innerHTML = `
            <input type="text" name="required_document[]" class="form-control" value="${req}" required>
            <button type="button" class="btn btn-danger removeRequirementBtn"><i class="fas fa-trash-alt"></i></button>
        `;
        reqContainer.appendChild(row);
        row.querySelector('.removeRequirementBtn').addEventListener('click', () => row.remove());
    });
});


// Add new requirement in edit modal
document.getElementById('editAddRequirementBtn').addEventListener('click', () => {
    const container = document.getElementById('editRequirementsContainer');
    const row = document.createElement('div');
    row.classList.add('input-group', 'mb-2', 'requirement-row');
    row.innerHTML = `
        <input type="text" name="required_document[]" class="form-control" placeholder="Enter requirement" required>
        <button type="button" class="btn btn-danger removeRequirementBtn"><i class="fas fa-trash-alt"></i></button>
    `;
    container.appendChild(row);
    row.querySelector('.removeRequirementBtn').addEventListener('click', () => row.remove());
});

document.addEventListener('DOMContentLoaded', function () {
    const table = document.getElementById('scholarshipTable');

    table.addEventListener('click', function(e) {
        const btn = e.target.closest('.toggleStatusBtn');
        if (!btn) return;

        const id = btn.dataset.id;
        const action = btn.dataset.status;

        Swal.fire({
            title: `Are you sure you want to ${action.toLowerCase()} this scholarship?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: action==='Deactivate'?'#ffc107':'#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: action
        }).then(result => {
            if(result.isConfirmed) {
                window.location.href = `includes/scholarship_toggle_status.php?id=${id}&action=${action}`;
            }
        });
    });
});



</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.delete-btn').forEach(function(button) {
        button.addEventListener('click', function (e) {
            e.preventDefault();
            const scholarshipId = this.getAttribute('data-id');

            Swal.fire({
                title: 'Are you sure?',
                text: "This action cannot be undone.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = `scholarship_delete.php?id=${scholarshipId}`;
                }
            });
        });
    });
});
</script>

<?php if (isset($_GET['status'])): ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const status = "<?php echo $_GET['status']; ?>";

    if (status === "success") {
        Swal.fire({
            icon: 'success',
            title: 'Scholarship Added!',
            text: 'The scholarship was successfully created.',
            timer: 3000,
            showConfirmButton: false
        });
    }
    else if (status === "edited") {
        Swal.fire({
            icon: 'success',
            title: 'Scholarship Updated!',
            text: 'Changes have been saved successfully.',
            timer: 3000,
            showConfirmButton: false
        });
    }
    else if (status === "status_updated") {
        Swal.fire({
            icon: 'success',
            title: 'Status Updated!',
            text: 'The scholarship status has been changed.',
            timer: 3000,
            showConfirmButton: false
        });
    }
    else if (status === "forbidden") {
        Swal.fire({
            icon: 'error',
            title: 'Access Denied',
            text: 'You do not have permission to modify this scholarship.',
            confirmButtonColor: '#d33'
        });
    }
    else if (status === "notfound") {
        Swal.fire({
            icon: 'warning',
            title: 'Not Found',
            text: 'The requested scholarship could not be found.',
            confirmButtonColor: '#f0ad4e'
        });
    }
    else if (status === "duplicate") {
        Swal.fire({
            icon: 'error',
            title: 'Duplicate Scholarship',
            text: 'A scholarship with this type already exists.',
            confirmButtonColor: '#d33'
        });
    }
    else if (status === "deleted") {
    Swal.fire({
        icon: 'success',
        title: 'Scholarship Deleted!',
        text: 'The scholarship has been removed.',
        confirmButtonColor: '#3085d6'
    });
    }
    else if (status === "forbidden_delete") {
        Swal.fire({
            icon: 'error',
            title: 'Deletion Denied',
            text: 'You do not have permission to delete this scholarship.',
            confirmButtonColor: '#d33'
        });
    }
});
</script>
<?php endif; ?>
</body>
</html>
