<?php
include '../includes/config.php';
include 'includes/lock.php';

if (!($_SESSION['is_head_admin'] ?? false)) {
    header("Location: main.php"); // or another page
    exit;
}
// Handle insert
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['addCampus'])) {
    $campus_name = mysqli_real_escape_string($conn, trim($_POST['campus_name']));
    $address = mysqli_real_escape_string($conn, trim($_POST['address']));

    if (!empty($campus_name) && !empty($address)) {

        // Check for duplicate campus (case-insensitive)
        $check = mysqli_query($conn, "SELECT ID FROM campuses 
                                      WHERE LOWER(Campus) = LOWER('$campus_name') 
                                      LIMIT 1");
        if (mysqli_num_rows($check) > 0) {
            // Redirect with duplicate status
            header("Location: " . $_SERVER['PHP_SELF'] . "?status=duplicate");
            exit;
        }

        // Insert if no duplicate
        mysqli_query($conn, "INSERT INTO campuses (Campus, Address) VALUES ('$campus_name', '$address')");
        header("Location: " . $_SERVER['PHP_SELF'] . "?status=success");
        exit;
    } else {
        header("Location: " . $_SERVER['PHP_SELF'] . "?status=error");
        exit;
    }
}


// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['editCampus'])) {
    $edit_id = $_POST['edit_id'];
    $campus_name = mysqli_real_escape_string($conn, $_POST['campus_name']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);

    if (!empty($campus_name) && !empty($address)) {
        mysqli_query($conn, "UPDATE campuses SET Campus='$campus_name', Address='$address' WHERE ID=$edit_id");
        header("Location: " . $_SERVER['PHP_SELF'] . "?status=updated");
        exit;
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);

    // Turn off MySQLi error reporting to catch error manually
    mysqli_report(MYSQLI_REPORT_OFF);

    if (mysqli_query($conn, "DELETE FROM campuses WHERE ID=$delete_id")) {
        header("Location: " . $_SERVER['PHP_SELF'] . "?status=deleted");
    } else {
        if (mysqli_errno($conn) == 1451) {
            // Foreign key constraint error
            header("Location: " . $_SERVER['PHP_SELF'] . "?status=foreign_key_block");
        } else {
            // General error
            header("Location: " . $_SERVER['PHP_SELF'] . "?status=error");
        }
    }
    exit;
}



// Fetch campuses
$campuses = mysqli_query($conn, "SELECT * FROM campuses ORDER BY ID ASC");

partials("layouts/private-head");
partials("layouts/admin/nav");
partials("layouts/admin/sidebar");
?>

<body class="sb-nav-fixed">

    <div id="layoutSidenav_content">
        <main class="container-fluid px-4 mt-4">
            <!-- Card -->
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold"><i class="fas fa-university me-1"></i> Manage Campus </h5>
                </div>

                <div class="card-body">
                    <!-- Add Button -->
                    <div class="mb-3">
                        <button class="btn btn-success btn-md" data-bs-toggle="modal" data-bs-target="#addCampusModal">
                            <i class="fas fa-plus-circle me-1"></i> Add Campus
                        </button>
                    </div>

                    <!-- Campus Table -->
                    <table class="table table-bordered table-hover " id="datatablesSimple">
                        <thead class="table-light text-center">
                            <tr>
                                <th>Campus Name</th>
                                <th>Address</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($campuses) > 0): ?>
                                <?php while ($row = mysqli_fetch_assoc($campuses)): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($row['Campus']) ?></td>
                                        <td><?= htmlspecialchars($row['Address']) ?></td>
                                        <td class="text-center">
                                            <button
                                                class="btn btn-sm btn-primary me-1 editBtn"
                                                data-id="<?= $row['ID'] ?>"
                                                data-name="<?= htmlspecialchars($row['Campus']) ?>"
                                                data-address="<?= htmlspecialchars($row['Address']) ?>"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editCampusModal">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <a href="?delete=<?= $row['ID'] ?>"
                                                class="btn btn-sm btn-danger btn-delete"
                                                data-id="<?= $row['ID'] ?>">
                                                <i class="fas fa-trash-alt"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="3" class="text-center text-muted">No campuses found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Add Campus Modal -->
            <div class="modal fade" id="addCampusModal" tabindex="-1" aria-labelledby="addCampusModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <form method="POST" action="">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">+Add Campus</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="alert alert-info p-2">
                                <small>Fields marked with <span class="text-danger">*</span> are required.</small>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label for="campus_name" class="form-label ">Campus Name<span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="campus_name" id="campus_name" required>
                                </div>
                                <div class="mb-3">
                                    <label for="address" class="form-label ">Address<span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="address" id="address" required>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" name="addCampus" class="btn btn-success">Add</button>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <!-- Edit Campus Modal -->
            <div class="modal fade" id="editCampusModal" tabindex="-1" aria-labelledby="editCampusModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <form method="POST" action="">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Edit Campus</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <!-- Hidden field to store campus ID -->
                                <input type="hidden" name="edit_id" id="edit_id">

                                <div class="mb-3">
                                    <label for="edit_campus_name" class="form-label fw-bold">Campus Name</label>
                                    <input type="text" class="form-control" name="campus_name" id="edit_campus_name" required>
                                </div>
                                <div class="mb-3">
                                    <label for="edit_address" class="form-label fw-bold">Address</label>
                                    <input type="text" class="form-control" name="address" id="edit_address" required>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" name="editCampus" class="btn btn-primary">Update</button>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>


        </main>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"></script>
    <script>
        window.addEventListener('DOMContentLoaded', () => {
            new simpleDatatables.DataTable("#datatablesSimple");
        });

        // Edit Button Logic
        document.addEventListener('DOMContentLoaded', () => {
            // Initialize DataTable
            new simpleDatatables.DataTable("#datatablesSimple");

            // Handle Edit Button Click
            document.querySelectorAll('.editBtn').forEach(button => {
                button.addEventListener('click', () => {
                    const id = button.getAttribute('data-id');
                    const name = button.getAttribute('data-name');
                    const address = button.getAttribute('data-address');

                    // Populate modal fields
                    document.getElementById('edit_id').value = id;
                    document.getElementById('edit_campus_name').value = name;
                    document.getElementById('edit_address').value = address;
                });
            });
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/scripts.js"></script>


</body>
<?php if (isset($_GET['status'])): ?>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            let status = "<?= $_GET['status'] ?>";
            switch (status) {
                case 'success':
                    Swal.fire({
                        icon: 'success',
                        title: 'Campus added successfully!',
                        showConfirmButton: false,
                        timer: 3000
                    });
                    break;
                case 'updated':
                    Swal.fire({
                        icon: 'success',
                        title: 'Campus updated successfully!',
                        showConfirmButton: false,
                        timer: 3000
                    });
                    break;
                case 'duplicate':
                    Swal.fire({
                        icon: 'warning',
                        title: 'Duplicate campus!',
                        text: 'A campus with this name already exists.',
                        showConfirmButton: false,
                        timer: 3000
                    });
                    break;
                case 'deleted':
                    Swal.fire({
                        icon: 'success',
                        title: 'Campus deleted successfully!',
                        showConfirmButton: false,
                        timer: 3000
                    });
                    break;
                case 'foreign_key_block':
                    Swal.fire({
                        icon: 'error',
                        title: 'Cannot delete campus!',
                        text: 'It is still referenced by other records like applicants or admins.',
                        showConfirmButton: false,
                        timer: 3000
                    });
                    break;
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
    document.addEventListener('DOMContentLoaded', function() {
        const deleteButtons = document.querySelectorAll('.btn-delete');

        deleteButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const id = this.getAttribute('data-id');
                const url = `?delete=${id}`;

                Swal.fire({
                    title: 'Are you sure?',
                    text: "This action cannot be undone!",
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


</html>