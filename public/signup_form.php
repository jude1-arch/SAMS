<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="bootstrap-5.3.2-dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="bootstrap-5.3.2-dist/js/bootstrap.bundle.min.js"></script>
	<title>Sign Up</title>
</head>
<body class="bg-gradient-primary">

<?php include('includes/header.php') ?>

<div class="container">
  <div class="card o-hidden border-0 shadow-lg my-5">
    <div class="card-body p-0">
      <div class="row">
        <div class="col-lg-5 d-none d-lg-block bg-register-image"></div>
        <div class="col-lg-7">
          <div class="p-5">
            <div class="text-center">
              <h1 class="h4 text-gray-900 mb-4">Create an Account!</h1>
            </div>

            <form class="user" action="includes/signup_process.php" method="POST" onsubmit="return validateForm();">

  <!-- Row 1: First, Middle, Last Name -->
  <div class="row mb-3">
    <div class="col-sm-4">
      <input type="text" class="form-control form-control-user" name="first_name" placeholder="First Name" required>
    </div>
    <div class="col-sm-4">
      <input type="text" class="form-control form-control-user" name="middle_name" placeholder="Middle Name">
    </div>
    <div class="col-sm-4">
      <input type="text" class="form-control form-control-user" name="last_name" placeholder="Last Name" required>
    </div>
  </div>

  <!-- Row 2: Email -->
  <div class="mb-3">
    <input type="email" class="form-control form-control-user" name="email" placeholder="Email Address" required>
  </div>

  <!-- Row 3: Student Number, Year Level, Campus -->
  <div class="row mb-3">
    <div class="col-sm-4">
      <input type="text" class="form-control form-control-user" name="student_number" placeholder="Student Number" required>
    </div>
    <div class="col-sm-4">
      <select name="year_level" class="form-select" required>
        <option value="">Year Level</option>
        <option value="1st Year">1st Year</option>
        <option value="2nd Year">2nd Year</option>
        <option value="3rd Year">3rd Year</option>
        <option value="4th Year">4th Year</option>
      </select>
    </div>
    <div class="col-sm-4">
      <select name="campus_id" class="form-select" required>
        <option value="">Select Campus</option>
        <?php
        include('includes/config.php');
        $campus_query = mysqli_query($conn, "SELECT ID, Campus FROM campuses ORDER BY Campus");
        while ($campus = mysqli_fetch_assoc($campus_query)) {
            echo "<option value='{$campus['ID']}'>{$campus['Campus']}</option>";
        }
        ?>
      </select>
    </div>
  </div>

  <!-- Row 4: Sex, Birthdate, Age -->
  <div class="row mb-3">
    <div class="col-sm-4">
      <select name="sex" class="form-select" required>
        <option value="">Sex</option>
        <option value="Male">Male</option>
        <option value="Female">Female</option>
      </select>
    </div>
    <div class="col-sm-4">
      <input type="date" name="birthdate" id="birthdate" class="form-control" required>
    </div>
    <div class="col-sm-4">
      <input type="number" name="age" id="age" class="form-control" placeholder="Age" readonly>
    </div>
  </div>
  <script>
    document.getElementById('birthdate').addEventListener('change', function() {
        let dob = new Date(this.value);
        let diff = Date.now() - dob.getTime();
        let age = new Date(diff).getUTCFullYear() - 1970;
        document.getElementById('age').value = age;
    });
  </script>

  <!-- Row 5: Username, Password, Repeat Password -->
  <div class="row mb-3">
    <div class="col-sm-4">
      <input type="text" class="form-control form-control-user" name="username" placeholder="Username" required>
    </div>
    <div class="col-sm-4">
      <input type="password" class="form-control form-control-user" name="password" id="password" placeholder="Password" required>
    </div>
    <div class="col-sm-4">
      <input type="password" class="form-control form-control-user" name="repeatpassword" id="repeatpassword" placeholder="Repeat Password" required>
    </div>
  </div>

  <!-- Submit -->
  <input type="submit" name="submit" class="btn btn-primary btn-user btn-block" value="Register Account">
</form>


            <hr>
            <div class="text-center">
              <a class="small" href="forgot-password.html">Forgot Password?</a>
            </div>
            <div class="text-center">
              <a class="small" href="index.php">Already have an account? Login!</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php if (isset($_GET['status'])): ?> 
<script>
    document.addEventListener('DOMContentLoaded', function () {
        let message = <?= json_encode($_GET['status']) ?>;
        let type = 'info';

        if (message.toLowerCase().includes('successful')) type = 'success';
        else if (message.toLowerCase().includes('mismatch') || message.toLowerCase().includes('exists')) type = 'warning';
        else type = 'error';

        Swal.fire({
            title: message,
            icon: type,
            confirmButtonText: 'OK'
        }).then(() => {
            // Redirect logic
            if (type === 'success') {
                window.location.href = 'index.php'; // Redirect only after success
            }
        });
    });
</script>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- Bootstrap and jQuery -->
<script src="vendor/jquery/jquery.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="vendor/jquery-easing/jquery.easing.min.js"></script>
<script src="js/sb-admin-2.min.js"></script>


</body>
</html>
