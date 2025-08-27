<?php
$user_id = $_SESSION['account_id'] ?? 0;

$query = "SELECT First_name FROM applicants WHERE account_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$first_name = ($row = $result->fetch_assoc()) ? $row['First_name'] : "User";
if (!empty($_SESSION['username'])) {
  $query = "SELECT CONCAT(Semester, ' semester', ', S.Y. ', Start_year, '-', End_year) as cursy FROM settings WHERE Status = 'Active'";
  $stmt = $conn->prepare($query);
  $stmt->execute();
  $result = $stmt->get_result();
  $activeSchoolYear = $result->fetch_column();
}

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
    <a class="navbar-brand d-flex align-items-center" href="/">
      <img src="assets/image/logo.png" alt="Logo" class="navbar-logo me-2">
      <span class="fw-medium">CAGAYAN STATE UNIVERSITY</span>
    </a>
    <?php if (!empty($_SESSION['username'])): ?>
      <small class="text-white"><?= $activeSchoolYear ?></small>
    <?php endif ?>
    <!-- Mobile Toggle -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu"
      aria-controls="navbarMenu" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <?php if (!empty($_SESSION['username'])): ?>
      <!-- Navbar Menu -->
      <div class="collapse navbar-collapse" id="navbarMenu">
        <ul class="navbar-nav ms-auto align-items-md-center">

          <!-- Main Links -->
          <li class="nav-item">
            <a class="nav-link" href="/">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="scholarships">Scholarships</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="my_application">Application</a>
          </li>

          <!-- Divider (only on mobile) -->
          <li class="nav-item d-md-none">
            <hr class="dropdown-divider">
          </li>

          <!-- Profile Dropdown (desktop only) -->
          <li class="nav-item dropdown d-none d-md-block">
            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="profileDropdown"
              role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <img src="assets/image/profile.png" alt="Profile" width="30" class="me-2" style="filter: brightness(0) invert(1);">
              <?= htmlspecialchars($first_name) ?>
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
              <li><a class="dropdown-item" href="<?= BASE_URL ?>/api/auth/logout">Logout</a></li>
            </ul>
          </li>

          <!-- Logout link (mobile only) -->
          <li class="nav-item d-md-none">

          </li>
          <li class="nav-item d-md-none">
            <a class="nav-link" href="<?= BASE_URL ?>/api/auth/logout">Logout</a>
          </li>
        </ul>
      </div>
    <?php else: ?>
      <div class="collapse navbar-collapse" id="navbarMenu">
        <ul class="navbar-nav ms-auto align-items-md-center">
          <li class="nav-item">
            <a class="nav-link" href="<?= BASE_URL ?>/auth/login">Login</a>
          </li>
        </ul>
      </div>
    <?php endif ?>
  </div>
</nav>