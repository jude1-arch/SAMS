<?php
include 'includes/lock.php';
include '../includes/config.php';


$isHeadAdmin = $_SESSION['is_head_admin'] ?? false;
$sessionCampusId = $_SESSION['campus_id'] ?? null;

// Get filter (head admin can override campus from dropdown)
$filter_campus = $isHeadAdmin ? ($_GET['campus_id'] ?? '') : $sessionCampusId;

// Fetch campuses
$campuses = mysqli_query($conn, "SELECT * FROM campuses");

// Fetch departments with campus info (needed for dropdown)
$departments_query = "
    SELECT departments.*, campuses.Campus 
    FROM departments 
    JOIN campuses ON departments.campus_id = campuses.ID";

$programs_query = "
    SELECT programs.*, departments.Department_description, campuses.Campus 
    FROM programs 
    JOIN departments ON programs.Department_id = departments.ID 
    JOIN campuses ON departments.campus_id = campuses.ID";

// Apply campus filter before executing queries
if (!empty($filter_campus)) {
    $departments_query .= " WHERE departments.campus_id = '" . mysqli_real_escape_string($conn, $filter_campus) . "'";
    $programs_query .= " WHERE campuses.ID = '" . mysqli_real_escape_string($conn, $filter_campus) . "'";
}

// Run queries AFTER applying filters
$departments = mysqli_query($conn, $departments_query);
if (!$departments) {
    die("Department query failed: " . mysqli_error($conn));
}

$programs = mysqli_query($conn, $programs_query);
if (!$programs) {
    die("Program query failed: " . mysqli_error($conn));
}
partials("layouts/private-head");
partials("layouts/admin/nav");
partials("layouts/admin/sidebar");
?>

<body class="sb-nav-fixed">
    <div id="layoutSidenav_content">
        <main class="container-fluid px-4 mt-4">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold"><i class="fas fa-book me-1"></i> Manage Program </h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                        <?php if (!$isHeadAdmin): ?>
                            <button class="btn btn-success btn-md" data-bs-toggle="modal" data-bs-target="#addProgramModal">
                                <i class="fas fa-plus-circle me-1"></i> Add Program
                            </button>
                        <?php endif; ?>
                        <?php if ($isHeadAdmin): ?>
                            <form method="GET" class="d-flex align-items-center gap-2">
                                <label for="campusFilter" class="fw-bold mb-0">Filter by Campus:</label>
                                <select name="campus_id" id="campusFilter" class="form-select w-auto" onchange="this.form.submit()">
                                    <option value="">All Campuses</option>
                                    <?php mysqli_data_seek($campuses, 0);
                                    while ($campus = mysqli_fetch_assoc($campuses)): ?>
                                        <option value="<?= $campus['ID'] ?>" <?= $filter_campus == $campus['ID'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($campus['Campus']) ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </form>
                        <?php endif; ?>
                    </div>
                    <table class="table table-bordered table-hover align-middle" id="datatablesSimple">
                        <thead class="table-light text-center">
                            <tr>
                                <th>Program Code</th>
                                <th>Program Description</th>
                                <th>Department</th>
                                <th>Campus</th>
                                <?php if (!$isHeadAdmin): ?>
                                    <th>Action</th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($programs)): ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['Program_code']) ?></td>
                                    <td><?= htmlspecialchars($row['Program_description']) ?></td>
                                    <td><?= htmlspecialchars($row['Department_description']) ?></td>
                                    <td><?= htmlspecialchars($row['Campus']) ?></td>
                                    <?php if (!$isHeadAdmin): ?>
                                        <td class="text-center">
                                            <button class="btn btn-sm btn-primary me-1 editBtn"
                                                data-id="<?= $row['ID'] ?>"
                                                data-code="<?= htmlspecialchars($row['Program_code']) ?>"
                                                data-description="<?= htmlspecialchars($row['Program_description']) ?>"
                                                data-department="<?= $row['Department_id'] ?>"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editProgramModal">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <a href="includes/program_delete.php?id=<?= $row['ID'] ?>"
                                                class="btn btn-sm btn-danger btn-delete-program"
                                                data-id="<?= $row['ID'] ?>">
                                                <i class="fas fa-trash-alt"></i>
                                            </a>
                                        </td>
                                    <?php endif; ?>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Add Program Modal -->
            <!-- ADD PROGRAM MODAL -->
            <div class="modal fade" id="addProgramModal" tabindex="-1" aria-labelledby="addProgramModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <form action="includes/program_add.php" method="POST" id="addProgramForm">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Add Program</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="alert alert-info p-2">
                                <small>Fields marked with <span class="text-danger">*</span> are required.</small>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label>Program Code<span class="text-danger">*</span></label>
                                    <input type="text" name="program_code" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label>Program Description<span class="text-danger">*</span></label>
                                    <input type="text" name="program_description" class="form-control" required>
                                </div>
                                <?php if ($isHeadAdmin): ?>
                                    <div class="mb-3">
                                        <label>Campus</label>
                                        <select name="campus_id" id="campusSelect" class="form-select" required>
                                            <option value="">Select Campus</option>
                                            <?php
                                            $campuses = mysqli_query($conn, "SELECT ID, Campus FROM campuses");
                                            while ($row = mysqli_fetch_assoc($campuses)) {
                                                echo '<option value="' . $row['ID'] . '">' . $row['Campus'] . '</option>';
                                            }
                                            ?>
                                        </select>
                                    </div>
                                <?php endif; ?>
                                <div class="mb-3">
                                    <label>Department<span class="text-danger">*</span></label>
                                    <select name="Department_id" id="departmentSelect" class="form-select" required>
                                        <option value="">Select Department</option>
                                        <?php
                                        if ($isHeadAdmin) {
                                        } else {
                                            $campus_id = $sessionCampusId;
                                            $departments = mysqli_query($conn, "SELECT ID, Department_description FROM departments WHERE campus_id = '$campus_id'");
                                            while ($row = mysqli_fetch_assoc($departments)) {
                                                echo "<option value='{$row['ID']}'>{$row['Department_description']}</option>";
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-success">Add</button>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Edit Modal -->
            <div class="modal fade" id="editProgramModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <form action="includes/program_edit.php" method="POST" class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Edit Program</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" name="program_id" id="edit_program_id">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Program Code</label>
                                <input type="text" name="program_code" id="edit_program_code" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Program Description</label>
                                <input type="text" name="program_description" id="edit_program_description" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Department</label>
                                <select name="Department_id" id="edit_department_id" class="form-select" required>
                                    <?php mysqli_data_seek($departments, 0);
                                    while ($dept = mysqli_fetch_assoc($departments)): ?>
                                        <option value="<?= $dept['ID'] ?>">
                                            <?= $dept['Department_description'] ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" name="edit_program" class="btn btn-primary">Update</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>

        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            new simpleDatatables.DataTable("#datatablesSimple");

            document.querySelectorAll('.editBtn').forEach(button => {
                button.addEventListener('click', () => {
                    document.getElementById('edit_program_id').value = button.dataset.id;
                    document.getElementById('edit_program_code').value = button.dataset.code;
                    document.getElementById('edit_program_description').value = button.dataset.description;
                    document.getElementById('edit_department_id').value = button.dataset.department;
                });
            });
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const campusSelect = document.getElementById('campusSelect');
            const departmentSelect = document.getElementById('departmentSelect');

            if (campusSelect && departmentSelect) {
                campusSelect.addEventListener('change', function() {
                    const campusId = this.value;

                    if (campusId) {
                        fetch(`includes/fetch_departments.php?campus_id=${campusId}&t=${new Date().getTime()}`)
                            .then(response => response.json())
                            .then(data => {
                                departmentSelect.innerHTML = '<option value="">Select Department</option>';
                                data.forEach(dept => {
                                    const option = document.createElement('option');
                                    option.value = dept.ID;
                                    option.textContent = dept.department_description;
                                    departmentSelect.appendChild(option);
                                });
                            })
                            .catch(error => console.error('Error:', error));
                    } else {
                        departmentSelect.innerHTML = '<option value="">Select Department</option>';
                    }
                });
            }
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const deleteProgramButtons = document.querySelectorAll('.btn-delete-program');

            deleteProgramButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault(); // Prevent default anchor behavior

                    const url = this.getAttribute('href');

                    Swal.fire({
                        title: 'Are you sure?',
                        text: "This action cannot be undone.",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Yes, delete it!'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = url;
                        }
                    });
                });
            });
        });
    </script>



    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const status = new URLSearchParams(window.location.search).get("status");

            if (!status) return;

            let alertConfig;

            switch (status) {
                case 'added':
                    alertConfig = {
                        icon: 'success',
                        title: 'Program added successfully!'
                    };
                    break;
                case 'updated':
                    alertConfig = {
                        icon: 'success',
                        title: 'Program updated successfully!'
                    };
                    break;
                case 'deleted':
                    alertConfig = {
                        icon: 'success',
                        title: 'Program deleted successfully!'
                    };
                    break;
                case 'duplicate':
                    alertConfig = {
                        icon: 'warning',
                        title: 'Duplicate Program',
                        text: 'A program with this code already exists in the selected department.'
                    };
                    break;
                case 'delete_error':
                    alertConfig = {
                        icon: 'error',
                        title: 'Failed to delete program.',
                        text: 'An error occurred while deleting.'
                    };
                    break;
                case 'foreign_key_block':
                    alertConfig = {
                        icon: 'error',
                        title: 'Delete blocked!',
                        text: 'This program is in use and cannot be deleted due to a foreign key constraint.'
                    };
                    break;
                case 'missing':
                    alertConfig = {
                        icon: 'warning',
                        title: 'All fields are required.'
                    };
                    break;
                case 'add_error':
                    alertConfig = {
                        icon: 'error',
                        title: 'Failed to add program.',
                        text: 'Please try again or check your database connection.'
                    };
                    break;
                case 'error':
                    alertConfig = {
                        icon: 'error',
                        title: 'Update failed.',
                        text: 'There was a problem updating the program.'
                    };
                    break;
                case 'not_found':
                    alertConfig = {
                        icon: 'warning',
                        title: 'Program not found.'
                    };
                    break;
                case 'invalid':
                    alertConfig = {
                        icon: 'error',
                        title: 'Invalid request.'
                    };
                    break;

                default:
                    alertConfig = null;
            }

            if (alertConfig) {
                Swal.fire({
                    icon: alertConfig.icon,
                    title: alertConfig.title,
                    text: alertConfig.text || '',
                    timer: 3000,
                    showConfirmButton: false,
                    position: 'center'
                });
            }
        });
    </script>






</body>

</html>