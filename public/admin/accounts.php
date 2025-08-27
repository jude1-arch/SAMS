<?php
include 'includes/lock.php';
include '../includes/config.php';
$isHeadAdmin = $_SESSION['is_head_admin'] ?? false;
$campusId = $_SESSION['campus_id'] ?? null;

if ($isHeadAdmin) {
    $query = "SELECT * FROM accounts_view WHERE Account_type = 'student'";
} else {
    $query = "SELECT * FROM accounts_view WHERE Account_type = 'student' AND Campus_ID = " . intval($campusId);
}
// Fetch all campuses for the dropdown
$campusOptions = mysqli_query($conn, "SELECT ID, Campus FROM campuses ORDER BY Campus");

// Determine selected campus from GET (if any)
$selectedCampusId = $_GET['filter_campus'] ?? ($isHeadAdmin ? '' : $campusId);

// Modify query if campus filter is selected (even for head admin)
if ($selectedCampusId !== '') {
    $query = "SELECT * FROM accounts_view WHERE Account_type = 'student' AND Campus_ID = " . intval($selectedCampusId);
}


$result = mysqli_query($conn, $query);

partials("layouts/private-head");
partials("layouts/admin/nav");
partials("layouts/admin/sidebar");
?>

<div id="layoutSidenav_content">
    <main class="container-fluid px-4 mt-4">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="fw-bold">
                    <i class="fas fa-user me-1"></i>
                    Students
                </h5>
            </div>
            <div class="card-body">
                <?php if ($isHeadAdmin): ?>
                    <form method="GET" class="mb-3 d-flex align-items-center gap-2">
                        <label for="filter_campus" class="form-label mb-0"><strong>Filter by Campus:</strong></label>
                        <select id="filter_campus" name="filter_campus" class="form-select w-auto" onchange="this.form.submit()">
                            <option value="">All Campuses</option>
                            <?php while ($campus = mysqli_fetch_assoc($campusOptions)): ?>
                                <option value="<?= $campus['ID'] ?>" <?= ($campus['ID'] == $selectedCampusId) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($campus['Campus']) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </form>
                <?php endif ?>

                <table id="datatablesSimple" class="table table-bordered">
                    <thead>
                        <tr>
                            <?php if ($result && $row = mysqli_fetch_assoc($result)): ?>
                                <?php foreach ($row as $column => $value): ?>
                                    <?php if (!in_array($column, ['Campus_ID', 'ID', 'Account_type', 'Password'])): ?>
                                        <th><?= htmlspecialchars($column) ?></th>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                                <?php if (!$isHeadAdmin): ?>
                                    <th>Action</th>
                                <?php endif ?>
                                <?php mysqli_data_seek($result, 0); ?>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr>
                            <?php if ($result && $row = mysqli_fetch_assoc($result)): ?>
                                <?php foreach ($row as $column => $value): ?>
                                    <?php if (!in_array($column, ['Campus_ID', 'ID', 'Account_type', 'Password'])): ?>
                                        <th><?= htmlspecialchars($column) ?></th>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                                <?php if (!$isHeadAdmin): ?>
                                    <th>Action</th>
                                <?php endif ?>
                                <?php mysqli_data_seek($result, 0); ?>
                            <?php endif; ?>
                        </tr>
                    </tfoot>
                    <tbody>
                        <?php if (mysqli_num_rows($result) > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <?php foreach ($row as $column => $value): ?>
                                        <?php if (!in_array($column, ['Campus_ID', 'ID', 'Account_type', 'Password'])): ?>
                                            <td><?= htmlspecialchars($value) ?></td>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                    <?php if (!$isHeadAdmin): ?>
                                        <td>
                                            <button type="button"
                                                class="btn btn-sm btn-primary btn-edit"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editStudentModal"
                                                data-id="<?= $row['ID'] ?>"
                                                data-username="<?= htmlspecialchars($row['Username']) ?>"
                                                data-campus="<?= htmlspecialchars($row['Campus']) ?>"
                                                data-campus-id="<?= $row['Campus_ID'] ?>">
                                                <i class="fas fa-edit"></i>
                                            </button>


                                            <a href="includes/student_delete.php?id=<?= $row['ID'] ?>"
                                                class="btn btn-sm btn-danger btn-delete"
                                                data-id="<?= $row['ID'] ?>">
                                                <i class="fas fa-trash-alt"></i>
                                            </a>
                                        </td>
                                    <?php endif ?>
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
        <!-- Edit Student Modal -->
        <div class="modal fade" id="editStudentModal" tabindex="-1" aria-labelledby="editStudentModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="includes/student_edit.php" method="POST">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editStudentModalLabel">Edit Student</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" name="id" id="edit-id">

                            <div class="mb-3">
                                <label for="edit-username" class="form-label">Username</label>
                                <input type="text" class="form-control" name="username" id="edit-username" required>
                            </div>

                            <div class="mb-3">
                                <label for="edit-password" class="form-label">Password</label>
                                <input type="password" class="form-control" name="password" id="edit-password" placeholder="Leave blank to keep current password">
                            </div>

                            <div class="mb-3">
                                <label for="edit-campus" class="form-label">Campus</label>
                                <input type="text" class="form-control" id="edit-campus" readonly>
                                <input type="hidden" name="campus_id" id="edit-campus-id">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>


    </main>
</div>

<!-- DataTables and Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<script src="js/scripts.js"></script>
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
<script>
    window.addEventListener('DOMContentLoaded', () => {
        new simpleDatatables.DataTable("#datatablesSimple");
    });

    document.addEventListener('click', function(e) {
        if (e.target.closest('.btn-edit')) {
            let button = e.target.closest('.btn-edit');
            document.getElementById('edit-id').value = button.getAttribute('data-id');
            document.getElementById('edit-username').value = button.getAttribute('data-username');
            document.getElementById('edit-password').value = '';
            document.getElementById('edit-campus').value = button.getAttribute('data-campus');
            document.getElementById('edit-campus-id').value = button.getAttribute('data-campus-id');
        }
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('click', function(e) {
        if (e.target.closest('.btn-delete')) {
            e.preventDefault();
            let link = e.target.closest('.btn-delete').getAttribute('href');

            Swal.fire({
                title: 'Are you sure?',
                text: "This will permanently delete the student account.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = link;
                }
            });
        }
    });
</script>
<?php if (isset($_GET['status'])): ?>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        switch ("<?= $_GET['status'] ?>") {
            case "updated":
                Swal.fire({
                    title: 'Updated!',
                    text: 'Account has been updated successfully.',
                    icon: 'success',
                    timer: 1500,
                    showConfirmButton: false
                });
                break;

            case "update_error":
                Swal.fire({
                    title: 'Error!',
                    text: 'Failed to update account.',
                    icon: 'error'
                });
                break;

            case "unauthorized":
                Swal.fire({
                    title: 'Unauthorized!',
                    text: 'You must log in first.',
                    icon: 'warning'
                });
                break;
        }
    </script>
<?php endif; ?>


</body>

</html>