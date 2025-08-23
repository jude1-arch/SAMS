<?php 
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="bootstrap-5.3.2-dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="bootstrap-5.3.2-dist/js/bootstrap.bundle.min.js"></script>
	<title>Login</title>
	<style>
		/* Adjust padding for mobile */
		@media (max-width: 768px) {
			.form-container {
				padding: 1rem;
				margin: 0;
			}
			.logo {
				width: 50% !important;
			}
		}
	</style>
</head>
<body>

<div class="container-fluid">
	<!---left --->
    <div class="row vh-100">
        <!-- Left Side (Form) -->
        <div class="col-md-6 d-flex flex-column justify-content-center align-items-center">
            
            <div class="text-center mb-4">
                <img src="image/logo.png" class="logo w-25 mb-4 img-fluid" alt="Logo">
                <h4 class="text-center">Welcome!</h4> 
            </div>

            <form class="form-container w-100" style="max-width: 400px;" action="includes/login.php" method="post">
                <div class="mb-3">
                    <label class="form-label d-block d-sm-none">Username</label>
                    <div class="input-group">
                        <span class="input-group-text d-none d-sm-inline">Username:</span>
                        <input type="text" class="form-control" name="txtUname" placeholder="Enter Username">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label d-block d-sm-none">Password</label>
                    <div class="input-group">
                        <span class="input-group-text d-none d-sm-inline">Password:</span>
                        <input type="password" class="form-control" name="txtPassword" placeholder="Enter Password">
                    </div>
                </div>

                <p class="text-center fw-lighter fs-6">
                    Don't have an account yet? <a href="signup_form.php">Sign-Up</a>
                </p>

                <div class="text-center">
                    <input type="submit" class="btn text-light px-4 mt-2" name="btnLogIn" value="Login" style="background-color:brown;">
                </div>
            </form>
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

<?php if (isset($_GET['status'])): ?>
<script>
    document.addEventListener('DOMContentLoaded', function () {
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
            window.location.href = 'index.php';
        });
    });
</script>
<?php endif; ?>

</body>
</html>
