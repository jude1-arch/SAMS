<?php
$username = $_SESSION['username'] ?? 'Guest';
?>

<!DOCTYPE html>

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Dashboard - SB Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="css/styles.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <!-- Inside your <head> section -->
    <style>
        #logo {
            width: 50px;
            height: auto;
        }

        body.sb-sidenav-toggled #logo {
            width: 50px;
            margin-top: 0px;
            /* Margin when sidebar is OPEN */
        }



        .navbar-center {
            position: absolute;
            left: 50%;
        }

        #sidebarToggle {
            font-size: 1.6rem;
        }
    </style>


</head>

<body class="sb-nav-fixed">
    <!-- In your <body> -->
    <nav class="sb-topnav navbar navbar-expand" style="background-color:brown;">
        <!-- Logo + Toggle Group -->
        <div class="navbar-logo-group">
            <button class="btn btn-link btn-sm text-white" id="sidebarToggle" href="#">
                <i class="fas fa-bars"></i>
            </button>

            <a class="navbar-brand" href="main.php">
                <img src="../image/logo.png" alt="Logo" id="logo">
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
                    <li><a class="dropdown-item" href="../includes/logout.php">Logout</a></li>
                </ul>
            </li>
        </ul>

    </nav>
</body>

</html>