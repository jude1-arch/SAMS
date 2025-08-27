<?php
include 'includes/lock.php';
include '../includes/config.php';
$isHeadAdmin = $_SESSION['is_head_admin'] ?? false;
$campusId = $_SESSION['campus_id'] ?? null;
if (!($_SESSION['is_head_admin'] ?? false)) {
    header("Location: main.php"); // or another page
    exit;
}

if ($isHeadAdmin) {
    $query = "SELECT * FROM admin_view WHERE Account_type = 'campus_admin'";
} else {
    $query = "SELECT * FROM admin_view WHERE Account_type = 'campus_admin' AND Campus_ID  = " . intval($campusId);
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
                    <i class="fas fa-user fw-bold me-1"></i>
                    Admins Accounts
                </h5>
            </div>
            <div class="card-body">
                <button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#addAdminModal">
                    <i class="fas fa-plus-circle me-1"></i> Add Admin
                </button>
                <table id="datatablesSimple" class="table table-bordered">
                    <thead>
                        <tr>
                            <?php if ($result && $row = mysqli_fetch_assoc($result)): ?>
                                <?php foreach ($row as $column => $value): ?>
                                    <?php if (!in_array($column, ['Campus_ID', 'ID'])): ?>
                                        <th><?= htmlspecialchars($column) ?></th>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                                <th>Actions</th>
                                <?php mysqli_data_seek($result, 0); ?>
                            <?php endif; ?>
                        </tr>

                    </thead>
                    <tfoot>
                        <tr>
                            <?php if ($result && $row = mysqli_fetch_assoc($result)): ?>
                                <?php foreach ($row as $column => $value): ?>
                                    <th><?= htmlspecialchars($column) ?></th>
                                <?php endforeach; ?>
                                <th>Actions</th>
                                <?php mysqli_data_seek($result, 0); ?>
                            <?php endif; ?>

                        </tr>
                    </tfoot>
                    <tbody>
                        <?php if (mysqli_num_rows($result) > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <?php foreach ($row as $column => $value): ?>
                                        <?php if (!in_array($column, ['Campus_ID', 'ID'])): ?>
                                            <td><?= htmlspecialchars($value) ?></td>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                    <td>
                                        <button class="btn btn-sm btn-primary editBtn"
                                            data-id="<?= htmlspecialchars($row['ID']) ?>"
                                            data-username="<?= htmlspecialchars($row['Username']) ?>"
                                            data-campus="<?= htmlspecialchars($row['Campus_ID']) ?>"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editAdminModal">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <a href="#"
                                            class="btn btn-sm btn-danger deleteAdmin"
                                            data-id="<?= $row['ID'] ?>"
                                            title="Delete Admin">
                                            <i class="fas fa-trash-alt"></i>
                                        </a>

                                    </td>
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

        <!-- Add Admin Modal -->
        <div class="modal fade" id="addAdminModal" tabindex="-1" aria-labelledby="addAdminModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <form action="includes/admin_add.php" method="POST">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Add Admin Account</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label>Username</label>
                                <input type="text" name="username" required class="form-control">
                            </div>
                            <div class="mb-3">
                                <label>Password</label>
                                <input type="text" name="password" required class="form-control">
                            </div>
                            <div class="mb-3">
                                <label>Campus</label>
                                <select name="campus_id" class="form-select" required>
                                    <option value="">Select Campus</option>
                                    <?php
                                    $campuses = mysqli_query($conn, "SELECT ID, Campus FROM campuses");
                                    while ($campus = mysqli_fetch_assoc($campuses)) {
                                        echo "<option value='{$campus['ID']}'>{$campus['Campus']}</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button class="btn btn-primary" type="submit" name="btnAddAdmin">Add Admin</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>


        <!-- Edit Modal -->
        <div class="modal fade" id="editAdminModal" tabindex="-1">
            <div class="modal-dialog">
                <form action="includes/admin_edit.php" method="POST">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Edit Admin</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" name="id" id="edit_id">

                            <div class="mb-3">
                                <label>Username</label>
                                <input type="text" name="username" id="edit_username" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label>New Password <small class="text-muted">(Leave blank to keep current)</small></label>
                                <input type="text" name="password" id="edit_password" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label>Campus</label>
                                <select name="campus_id" id="edit_campus" class="form-select" required>
                                    <option value="">Select Campus</option>
                                    <?php
                                    mysqli_data_seek($campuses, 0); // Reset pointer
                                    while ($campus = mysqli_fetch_assoc($campuses)) {
                                        $campusId = htmlspecialchars($campus['ID']);
                                        $campusName = htmlspecialchars($campus['Campus']);
                                        echo "<option value='$campusId'>$campusName</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button class="btn btn-primary" type="submit" name="btnEditAdmin">Save Changes</button>
                        </div>
                    </div>
                </form>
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
</script>


<script>
    document.addEventListener('DOMContentLoaded', function() {
        const editModal = document.getElementById('editAdminModal');

        editModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;

            // Retrieve data from button
            const id = button.getAttribute('data-id');
            const username = button.getAttribute('data-username');
            const campus = button.getAttribute('data-campus');

            // Populate form fields
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_username').value = username;
            document.getElementById('edit_campus').value = campus;
        });
    });
</script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>



<?php if (isset($_SESSION['delete_success'])): ?>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Deleted!',
            text: 'Admin account has been deleted.',
            timer: 2000,
            showConfirmButton: false
        });
    </script>
<?php unset($_SESSION['delete_success']);
endif; ?>

<?php if (isset($_SESSION['delete_error'])): ?>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: '<?= addslashes($_SESSION['delete_error']) ?>',
        });
    </script>
<?php unset($_SESSION['delete_error']);
endif; ?>

<?php if (isset($_GET['status'])): ?>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            let status = "<?= $_GET['status'] ?>";
            switch (status) {
                case 'success':
                    Swal.fire({
                        icon: 'success',
                        title: 'Admin added successfully!',
                        showConfirmButton: false,
                        timer: 2000
                    });
                    break;
                case 'updated':
                    Swal.fire({
                        icon: 'success',
                        title: 'Admin updated successfully!',
                        showConfirmButton: false,
                        timer: 2000
                    });
                    break;
                case 'deleted':
                    Swal.fire({
                        icon: 'success',
                        title: 'Admin deleted successfully!',
                        showConfirmButton: false,
                        timer: 2000
                    });
                    break;
                case 'username_taken':
                    Swal.fire({
                        icon: 'warning',
                        title: 'Username already exists!',
                        text: 'Please choose a different username.',
                        showConfirmButton: true
                    });
                    break;
                case 'campus_taken':
                    Swal.fire({
                        icon: 'warning',
                        title: 'Campus already has an admin!',
                        text: 'Only one campus admin is allowed per campus.',
                        showConfirmButton: true
                    });
                    break;
                case 'error':
                default:
                    Swal.fire({
                        icon: 'error',
                        title: 'Something went wrong!',
                        text: 'Please enter valid details.',
                        showConfirmButton: true
                    });
                    break;
            }

        });
    </script>
<?php endif; ?>
<script>
    document.addEventListener('click', function(e) {
        if (e.target.closest('.deleteAdmin')) {
            e.preventDefault();
            const button = e.target.closest('.deleteAdmin');
            const adminId = button.getAttribute('data-id');

            Swal.fire({
                title: 'Are you sure?',
                text: "This will permanently delete the admin account.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = `includes/admin_delete.php?id=${adminId}`;
                }
            });
        }
    });
</script>
</body>


</html>