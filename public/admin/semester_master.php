<?php
include 'includes/lock.php';
include '../includes/config.php';

$isHeadAdmin = $_SESSION['is_head_admin'] ?? false;


$query = "SELECT * FROM settings ORDER BY ID DESC";
$result = mysqli_query($conn, $query);

partials("layouts/private-head");
partials("layouts/admin/nav");
partials("layouts/admin/sidebar");
?>

<body class="sb-nav-fixed">
    <div id="layoutSidenav_content">
        <main class="container-fluid px-4 mt-4">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold"><i class="fas fa-calendar me-1"></i> Manage Semester </h5>
                </div>

                <div class="card-body">
                    <div class="mb-3">
                        <?php if ($isHeadAdmin): ?>
                            <button class="btn btn-success btn-md" data-bs-toggle="modal" data-bs-target="#addModal">
                                <i class="fas fa-plus-circle me-1"></i> Add Semester
                            </button>
                        <?php endif ?>
                    </div>
                    <table id="datatablesSimple" class="table table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th>School Year</th>
                                <th>Semester</th>
                                <th>Status</th>
                                <?php if ($isHeadAdmin): ?>
                                    <th>Action</th>
                                <?php endif ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $count = 1;
                            $modalContent = '';

                            while ($row = mysqli_fetch_assoc($result)) {
                                $modalID = 'editModal' . $row['ID'];
                            ?>
                                <tr>
                                    <td><?= $row['Start_year'] . '-' . $row['End_year'] ?></td>
                                    <td><?= $row['Semester'] ?></td>
                                    <td>
                                        <span class="badge bg-<?= $row['Status'] == 'Active' ? 'success' : 'secondary' ?>">
                                            <?= $row['Status'] ?>
                                        </span>
                                    </td>
                                    <?php if ($isHeadAdmin): ?>
                                        <td>
                                            <div class="btn-group">
                                                <button type="button" class="btn btn-sm btn-secondary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                                    Actions
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end">
                                                    <li>
                                                        <a href="#" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#<?= $modalID ?>">
                                                            <i class="fas fa-edit me-2 text-primary"></i>Edit
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="#"
                                                            class="dropdown-item activate-semester <?= $row['Status'] == 'Active' ? 'disabled' : '' ?>"
                                                            data-id="<?= $row['ID'] ?>"
                                                            <?= $row['Status'] == 'Active' ? 'aria-disabled="true" tabindex="-1"' : '' ?>>
                                                            <i class="fas fa-bolt me-2 text-success"></i>Activate
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="#"
                                                            class="dropdown-item btn-delete-semester"
                                                            data-id="<?= $row['ID'] ?>">
                                                            <i class="fas fa-trash-alt me-2 text-danger"></i>Delete
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </td>
                                    <?php endif; ?>

                                </tr>
                            <?php

                                $modalContent .= '
<!-- Edit Semester Modal -->
<div class="modal fade" id="' . $modalID . '" tabindex="-1">
    <div class="modal-dialog">
        <form action="includes/semester_edit.php" method="POST" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Semester</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="semester_id" value="' . $row['ID'] . '">
                <div class="alert alert-info p-2">
                    <small>Fields marked with <span class="text-danger">*</span> are required.</small>
                </div>
                <div class="mb-3">
                    <label class="form-label">Semester <span class="text-danger">*</span></label>
                    <select name="semester" class="form-select" required>
                        <option value="">-- Select Semester --</option>
                        <option value="1st"' . ($row['Semester'] == '1st' ? ' selected' : '') . '>1st</option>
                        <option value="2nd"' . ($row['Semester'] == '2nd' ? ' selected' : '') . '>2nd</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">School Year <span class="text-danger">*</span></label>
                    <div class="d-flex gap-2">
                        <select name="start_year" class="form-select start-year-select" required data-selected="' . $row['Start_year'] . '"></select>
                        <span class="mt-2">—</span>
                        <select name="end_year" class="form-select end-year-select" required data-selected="' . $row['End_year'] . '"></select>

                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Save</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            </div>
        </form>
    </div>
</div>';
                            } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <!-- Add Semester Modal -->
    <div class="modal fade" id="addModal" tabindex="-1">
        <div class="modal-dialog">
            <form action="includes/semester_add.php" method="POST" class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">+ Add Semester</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <!-- Notice -->
                    <div class="alert alert-info p-2">
                        <small>Fields marked with <span class="text-danger">*</span> are required.</small>
                    </div>

                    <!-- Semester Dropdown -->
                    <div class="mb-3">
                        <label class="form-label">Semester <span class="text-danger">*</span></label>
                        <select name="semester" class="form-select" required>
                            <option value="">-- Select Semester --</option>
                            <option value="1st">1st</option>
                            <option value="2nd">2nd</option>
                        </select>
                    </div>

                    <!-- School Year -->
                    <div class="mb-3">
                        <label class="form-label">School Year <span class="text-danger">*</span></label>
                        <div class="d-flex gap-2">
                            <select name="start_year" id="start_year" class="form-select" required>
                                <option value="" disabled selected>--Start Year--</option>
                            </select>
                            <span class="mt-2">—</span>
                            <select name="end_year" id="end_year" class="form-select" required>
                                <option value="" disabled selected>--End Year--</option>
                            </select>
                        </div>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Add</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Output all edit modals below -->
    <?= $modalContent ?>

    <!-- SweetAlert Notifications -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="js/scripts.js"></script>
    <script>
        const status = new URLSearchParams(window.location.search).get('status');
        if (status) {
            let message = '';
            let icon = 'success';
            switch (status) {
                case 'added':
                    message = 'Semester added successfully.';
                    break;
                case 'updated':
                    message = 'Semester updated successfully.';
                    break;
                case 'activate':
                    message = 'Semester Activated.';
                    break;
                case 'deleted':
                    message = 'Semester deleted.';
                    break;
                case 'missing':
                    message = 'Please fill all fields.';
                    icon = 'warning';
                    break;
                case 'error':
                    message = 'Something went wrong.';
                    icon = 'error';
                    break;
                case 'foreign_key_block':
                    message = 'Cannot delete this semester — it is currently in use.';
                    icon = 'warning';
                    break;

            }

            if (message) {
                Swal.fire({
                    alert: true,
                    icon: icon,
                    title: message,
                    showConfirmButton: false,
                    timer: 3000
                });
            }
        }
    </script>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"></script>
    <script>
        window.addEventListener('DOMContentLoaded', () => {
            new simpleDatatables.DataTable("#datatablesSimple");
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const startYearSelect = document.getElementById('start_year');
            const endYearSelect = document.getElementById('end_year');

            const currentYear = new Date().getFullYear();
            const start = currentYear - 5;
            const end = currentYear + 5;

            // Add year options after placeholder
            for (let year = start; year <= end; year++) {
                startYearSelect.add(new Option(year, year));
                endYearSelect.add(new Option(year, year));
            }

            // Ensure placeholder remains the first selected option
            startYearSelect.selectedIndex = 0;
            endYearSelect.selectedIndex = 0;
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.body.addEventListener('click', function(e) {
                if (e.target.closest('.activate-semester')) {
                    e.preventDefault();
                    const button = e.target.closest('.activate-semester');
                    const semesterId = button.getAttribute('data-id');

                    if (!semesterId) {
                        Swal.fire("Error", "No semester ID found.", "error");
                        return;
                    }

                    Swal.fire({
                        title: "Set as active semester?",
                        icon: "question",
                        showCancelButton: true,
                        confirmButtonText: "Yes, activate it",
                        cancelButtonText: "Cancel"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = "includes/semester_activate.php?id=" + semesterId;
                        }
                    });
                }
            });
        });

        document.addEventListener("DOMContentLoaded", function() {
            // Confirmation for delete semester
            document.body.addEventListener('click', function(e) {
                if (e.target.closest('.btn-delete-semester')) {
                    e.preventDefault();
                    const button = e.target.closest('.btn-delete-semester');
                    const semesterId = button.getAttribute('data-id');

                    if (!semesterId) {
                        Swal.fire("Error", "No semester ID found.", "error");
                        return;
                    }

                    Swal.fire({
                        title: "Delete this semester?",
                        text: "This action cannot be undone.",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#d33",
                        cancelButtonColor: "#6c757d",
                        confirmButtonText: "Yes, delete it",
                        cancelButtonText: "Cancel"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = "includes/semester_delete.php?id=" + semesterId;
                        }
                    });
                }
            });
        });

        document.addEventListener('DOMContentLoaded', function() {
            const currentYear = new Date().getFullYear();
            const start = currentYear - 5;
            const end = currentYear + 5;

            document.querySelectorAll('.start-year-select, .end-year-select').forEach(select => {
                for (let year = start; year <= end; year++) {
                    const option = new Option(year, year);
                    select.add(option.cloneNode(true));
                }

                // Set selected value from data attribute
                const selected = select.getAttribute('data-selected');
                if (selected) {
                    select.value = selected;
                }
            });
        });
    </script>



</body>

</html>