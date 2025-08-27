<?php
include '../includes/config.php';
include 'includes/lock.php';

$isHeadAdmin = $_SESSION['is_head_admin'] ?? false;
$sessionCampusId = $_SESSION['campus_id'] ?? null;

$status = $_GET['status'] ?? '';

// Fetch campuses once and store in array
$campus_result = mysqli_query($conn, "SELECT * FROM campuses");
$campuses = [];
while ($row = mysqli_fetch_assoc($campus_result)) {
    $campuses[] = $row;
}

// Filter departments
$filter_campus = $isHeadAdmin ? ($_GET['campus_id'] ?? '') : $sessionCampusId;

$departments_query = "SELECT departments.*, campuses.Campus 
                      FROM departments 
                      JOIN campuses ON departments.campus_id = campuses.ID";
if ($filter_campus !== '') {
    $departments_query .= " WHERE departments.campus_id = '" . mysqli_real_escape_string($conn, $filter_campus) . "'";
}
$departments = mysqli_query($conn, $departments_query);

partials("layouts/private-head");
partials("layouts/admin/nav");
partials("layouts/admin/sidebar");
?>

<body class="sb-nav-fixed">
    <div id="layoutSidenav_content">
        <main class="container-fluid px-4 mt-4">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold"><i class="fas fa-university me-1"></i> Manage Departments</h5>
                </div>

                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                        <?php if (!$isHeadAdmin): ?>
                            <button class="btn btn-success btn-md" data-bs-toggle="modal" data-bs-target="#addModal">
                                <i class="fas fa-plus-circle me-1"></i> Add Department
                            </button>
                        <?php endif; ?>
                        <?php if ($isHeadAdmin): ?>
                            <form method="GET" class="d-flex align-items-center gap-2">
                                <label for="campusFilter" class="fw-bold mb-0">Filter by Campus:</label>
                                <select name="campus_id" id="campusFilter" class="form-select w-auto" onchange="this.form.submit()">
                                    <option value="">All Campuses</option>
                                    <?php foreach ($campuses as $campus): ?>
                                        <option value="<?= $campus['ID'] ?>" <?= $filter_campus == $campus['ID'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($campus['Campus']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </form>
                        <?php endif; ?>
                    </div>

                    <!-- Department Table -->
                    <table id="datatablesSimple" class="table table-bordered">
                        <thead class="table-light text-center">
                            <tr>
                                <th>Campus</th>
                                <th>Department Code</th>
                                <th>Department Description</th>
                                <?php if (!$isHeadAdmin): ?>
                                    <th>Action</th>
                                <?php endif; ?>

                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($departments) > 0): ?>
                                <?php while ($row = mysqli_fetch_assoc($departments)): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($row['Campus']) ?></td>
                                        <td><?= htmlspecialchars($row['Department_code']) ?></td>
                                        <td><?= htmlspecialchars($row['Department_description']) ?></td>
                                        <?php if (!$isHeadAdmin): ?>
                                            <td class="text-center">
                                                <button class="btn btn-sm btn-primary editBtn"
                                                    data-id="<?= $row['ID'] ?>"
                                                    data-code="<?= htmlspecialchars($row['Department_code']) ?>"
                                                    data-description="<?= htmlspecialchars($row['Department_description']) ?>"
                                                    data-campus="<?= $row['campus_id'] ?>"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#editModal">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <a href="includes/department_delete.php?id=<?= $row['ID'] ?>"
                                                    class="btn btn-sm btn-danger deleteBtn">
                                                    <i class="fas fa-trash-alt"></i>
                                                </a>
                                            </td>
                                        <?php endif; ?>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted">No departments found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <!-- Add Modal -->
    <div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form action="includes/department_add.php" method="POST" class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">+Add Department</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="alert alert-info p-2">
                    <small>Fields marked with <span class="text-danger">*</span> are required.</small>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Campus<span class="text-danger">*</span></label>
                        <?php if ($isHeadAdmin): ?>
                            <select name="campus_id" class="form-select" required>
                                <option value="">Select Campus</option>
                                <?php foreach ($campuses as $campus): ?>
                                    <option value="<?= $campus['ID'] ?>"><?= htmlspecialchars($campus['Campus']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        <?php else: ?>
                            <input type="hidden" name="campus_id" value="<?= $sessionCampusId ?>">
                            <input type="text" class="form-control" value="<?php
                                                                            foreach ($campuses as $campus) {
                                                                                if ($campus['ID'] == $sessionCampusId) {
                                                                                    echo htmlspecialchars($campus['Campus']);
                                                                                    break;
                                                                                }
                                                                            }
                                                                            ?>" readonly>
                        <?php endif; ?>

                    </div>
                    <div class="mb-3">
                        <label>Department Code<span class="text-danger">*</span></label>
                        <input type="text" name="department_code" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Department Description<span class="text-danger">*</span></label>
                        <input type="text" name="department_description" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Modal -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form action="includes/department_edit.php" method="POST" class="modal-content">
                <input type="hidden" name="id" id="edit-id">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Department</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="fw-bold">Campus</label>

                        <?php if ($isHeadAdmin): ?>
                            <!-- Head Admin: can select any campus -->
                            <select name="campus_id" id="edit-campus" class="form-select" required>
                                <?php foreach ($campuses as $campus): ?>
                                    <option value="<?= $campus['ID'] ?>"><?= htmlspecialchars($campus['Campus']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        <?php else: ?>
                            <!-- Campus Admin: show fixed campus -->
                            <input type="hidden" name="campus_id" value="<?= $sessionCampusId ?>">
                            <input type="text" class="form-control" value="<?php
                                                                            // Find campus name from array
                                                                            foreach ($campuses as $campus) {
                                                                                if ($campus['ID'] == $sessionCampusId) {
                                                                                    echo htmlspecialchars($campus['Campus']);
                                                                                    break;
                                                                                }
                                                                            }
                                                                            ?>" readonly>
                        <?php endif; ?>
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold">Department Code</label>
                        <input type="text" name="department_code" id="edit-code" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold">Department Description</label>
                        <input type="text" name="department_description" id="edit-description" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"></script>
    <script src="js/datatables-simple-demo.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            new simpleDatatables.DataTable("#datatablesSimple");

            // Handle edit button clicks
            document.querySelectorAll('.editBtn').forEach(button => {
                button.addEventListener('click', () => {
                    const id = button.getAttribute('data-id');
                    const code = button.getAttribute('data-code');
                    const description = button.getAttribute('data-description');
                    const campus = button.getAttribute('data-campus');

                    document.getElementById('edit-id').value = id;
                    document.getElementById('edit-code').value = code;
                    document.getElementById('edit-description').value = description;
                    document.getElementById('edit-campus').value = campus;
                });
            });

            // SweetAlert delete confirmation
            document.querySelectorAll('.deleteBtn').forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const url = this.href;
                    Swal.fire({
                        title: 'Are you sure?',
                        text: "This action cannot be undone!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Yes, delete it!'
                    }).then(result => {
                        if (result.isConfirmed) {
                            window.location.href = url;
                        }
                    });
                });
            });

            // SweetAlert for status messages
            <?php if (!empty($status)): ?>
                const status = "<?= $status ?>";

                switch (status) {
                    case 'added':
                        Swal.fire({
                            icon: 'success',
                            title: 'Department added successfully!',
                            showConfirmButton: false,
                            timer: 3000
                        });
                        break;
                    case 'updated':
                        Swal.fire({
                            icon: 'success',
                            title: 'Department updated successfully!',
                            showConfirmButton: false,
                            timer: 3000
                        });
                        break;
                    case 'deleted':
                        Swal.fire({
                            icon: 'success',
                            title: 'Department deleted successfully!',
                            showConfirmButton: false,
                            timer: 3000
                        });
                        break;
                    case 'foreign_key_block':
                        Swal.fire({
                            icon: 'error',
                            title: 'Cannot delete department!',
                            text: 'It is referenced by other records.',
                            showConfirmButton: false,
                            timer: 3000
                        });
                        break;
                    case 'empty':
                        Swal.fire({
                            icon: 'warning',
                            title: 'Please fill in all fields.',
                            showConfirmButton: true
                        });
                        break;
                    case 'duplicate':
                        Swal.fire({
                            icon: 'warning',
                            title: 'Duplicate department!',
                            text: 'This department already exists in the selected campus.',
                            showConfirmButton: false,
                            timer: 3000
                        });
                        break;

                    case 'unauthorized':
                        Swal.fire({
                            icon: 'error',
                            title: 'Unauthorized action.',
                            showConfirmButton: true
                        });
                        break;
                    case 'error':
                    default:
                        Swal.fire({
                            icon: 'error',
                            title: 'An error occurred. Please try again.',
                            showConfirmButton: true
                        });
                }
            <?php endif; ?>
        });
    </script>


</body>

</html>