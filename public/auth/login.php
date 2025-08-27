<?php
$title = "Login";
$fieldErrors = get_flash_message("login-field-errors");
$username = get_flash_message("username");
$password = get_flash_message("password");

partials("layouts/public-head");
?>
<div class="container-fluid">
    <!---left --->
    <div class="row vh-100">
        <!-- Left Side (Form) -->
        <a class="fixed-top p-2" href="/">Go back to Website</a>
        <div class="col-md-6 d-flex flex-column justify-content-center align-items-center">
            <div class="text-center mb-4">
                <img src="<?= BASE_URL ?>/assets/image/logo.png" class="logo w-25 mb-4 img-fluid" alt="CSU Logo">
                <h4 class="text-center">Welcome!</h4>
            </div>
            <form class="form-container w-100" style="max-width: 400px;" action="<?= BASE_URL ?>/api/auth/login" method="post">
                <div class="mb-3">
                    <label class="form-label d-block d-sm-none">Username</label>
                    <div class="input-group">
                        <span class="input-group-text d-none d-sm-inline">Username:</span>
                        <input type="text" class="form-control" name="txtUname" placeholder="Enter Username" autofocus value="<?= $username ?>">
                    </div>
                    <?php
                    if ($fieldErrors !== null):
                    ?>
                        <small class="text-danger"><?= $fieldErrors['username'] ?></small>
                    <?php endif ?>
                </div>

                <div class="mb-3">
                    <label class="form-label d-block d-sm-none">Password</label>
                    <div class="input-group">
                        <span class="input-group-text d-none d-sm-inline">Password:</span>
                        <input type="password" class="form-control" name="txtPassword" placeholder="Enter Password" value="<?= $password ?>">
                    </div>
                    <?php
                    if ($fieldErrors !== null):
                    ?>
                        <small class="text-danger"><?= $fieldErrors['password'] ?? "" ?></small>
                    <?php endif ?>
                </div>
                <div class="text-center">
                    <input type="submit" class="btn text-light px-4 mt-2" name="btnLogIn" value="Login" style="background-color:brown;">
                </div>
            </form>
            <small class="mt-5 text-center">
                &copy;<?= date("Y") ?> Capstone Project - Scholarship Application and Management System by
                <span style="color: #a52a2a" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-html="true" data-bs-title="<ul><li>Jude Michael Buenaventura</li><li>Daryll John Bulaqui</li><li>Terence Cishar Megino</li></ul>">
                    <b>CSU IT Students</b></span>.
            </small>
            <small class="text-center">For academic purpose only.</small>
        </div>

        <!-- Right Side (Banner) -->
        <div class="col-md-6 p-0 d-none d-md-flex justify-content-center align-items-center" style="background-color: brown;">
            <div class="bg-white p-5 shadow text-muted fst-italic">
                <h3>Cagayan State University - Andrews Campus Scholarship System</h3>
            </div>
        </div>
    </div>
</div>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener("DOMContentLoaded", () => {
        const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]')
        const tooltipList = [...tooltipTriggerList].map(el => new bootstrap.Tooltip(el))
    })
</script>

<?php if (isset($_GET['status'])): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let message = <?= json_encode($_GET['status']) ?>;
            let icon = 'info';

            if (message.toLowerCase().includes('incorrect') || message.toLowerCase().includes('not')) {
                icon = 'error';
            } else if (message.toLowerCase().includes('successful')) {
                icon = 'success';
            }

            Swal.fire({
                title: message,
                icon: icon,
                confirmButtonText: 'OK'
            }).then(() => {
                if (window.history.replaceState) {
                    const cleanUrl = window.location.origin + window.location.pathname;
                    window.history.replaceState({}, document.title, cleanUrl);
                }
            });
        });
    </script>
<?php endif; ?>

</body>

</html>