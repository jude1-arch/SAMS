<?php
$username = $_SESSION['username'] ?? 'Guest';
?>
<!-- In your <body> -->
<nav class="sb-topnav navbar navbar-expand" style="background-color:brown;">
    <!-- Logo + Toggle Group -->
    <div class="navbar-logo-group">
        <button class="btn btn-link btn-sm text-white" id="sidebarToggle" href="#">
            <i class="fas fa-bars"></i>
        </button>

        <a class="navbar-brand" href="/">
            <img src="/assets/image/logo.png" alt="Logo" id="logo" width="30">
        </a>
    </div>

    <!-- Spacer div to push dropdown to right -->
    <div class="flex-grow-1"></div>

    <!-- User Dropdown -->
    <ul class="navbar-nav ms-auto me-3 me-lg-4 d-flex align-items-center">
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fas fa-user fa-fw"></i> <span class="ms-1" style="color: white;"><?php echo htmlspecialchars($username); ?></span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                <li><a class="dropdown-item" href="#!">Settings</a></li>
                <li><a class="dropdown-item" href="#!">Activity Log</a></li>
                <li>
                    <hr class="dropdown-divider" />
                </li>
                <li><a class="dropdown-item" href="<?= BASE_URL ?>/api/auth/logout">Logout</a></li>
            </ul>
        </li>
    </ul>
</nav>