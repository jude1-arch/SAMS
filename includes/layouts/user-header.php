<?php
$user_id = $_SESSION['account_id'] ?? 0;

$query = "SELECT First_name FROM applicants WHERE account_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$first_name = ($row = $result->fetch_assoc()) ? $row['First_name'] : "User";
?>

<style>
  .navbar-logo {
    width: 35px;
  }
  @media (min-width: 768px) {
    .navbar-logo {
      width: 40px;
    }
  }
</style>

<nav class="navbar navbar-expand-md navbar-dark px-3 px-md-5 py-2" style="background-color: brown;">
  <div class="container-fluid">

    <!-- Brand: Logo + Text -->
    <a class="navbar-brand d-flex align-items-center" href="main.php">
      <img src="image/logo.png" alt="Logo" class="navbar-logo me-2">
      <span class="fw-medium">CAGAYAN STATE UNIVERSITY</span>
    </a>

    <!-- Mobile Toggle -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu"
      aria-controls="navbarMenu" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Navbar Menu -->
    <div class="collapse navbar-collapse" id="navbarMenu">
      <ul class="navbar-nav ms-auto align-items-md-center">

        <!-- Main Links -->
        <li class="nav-item">
          <a class="nav-link" href="main.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="scholarships.php">Scholarships</a>
        </li>
         <li class="nav-item">
          <a class="nav-link" href="my_application.php">Application</a>
        </li>

        <!-- Divider (only on mobile) -->
        <li class="nav-item d-md-none">
          <hr class="dropdown-divider">
        </li>

        <!-- Profile Dropdown (desktop only) -->
        <li class="nav-item dropdown d-none d-md-block">
          <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="profileDropdown"
             role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <img src="image/profile.png" alt="Profile" width="30" class="me-2">
            <?= htmlspecialchars($first_name) ?>
          </a>
          <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
            <li><a class="dropdown-item" href="includes/logout.php">Logout</a></li>
          </ul>
        </li>

        <!-- Logout link (mobile only) -->
         <li class="nav-item d-md-none">
          
        </li>
        <li class="nav-item d-md-none">
          <a class="nav-link" href="includes/logout.php">Logout</a>
        </li>
        

      </ul>
    </div>
  </div>
</nav>
