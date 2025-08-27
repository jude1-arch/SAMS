 <?php
    require_once getenv("BASE_PATH") . '/config/database.php';

    $activeSidebarLinkClass = "active-sidebar-link";
    $currentPath = str_replace(".php", "", strtok($_SERVER['REQUEST_URI'], '?'));

    $isHeadAdmin = $_SESSION['is_head_admin'] ?? false;
    $sessionCampusId = $_SESSION['campus_id'] ?? null;

    // Fetch distinct applications from the view
    $applications_query = $conn->query("
    SELECT 
        a.Scholarship_id,
        s.Scholarship_type,
        a.Campus_ID,
        a.Campus,
        a.Department_ID,
        a.Department_code,
        a.Program_ID,
        a.Program_code
    FROM application_view a
    JOIN scholarships s ON a.Scholarship_id = s.ID
    GROUP BY a.Scholarship_id, a.Campus_ID, a.Department_ID, a.Program_ID
");

    // Organize into a nested structure
    $sidebar_data = [];

    while ($row = $applications_query->fetch_assoc()) {
        $sid = $row['Scholarship_id'];
        $cid = $row['Campus_ID'];
        $did = $row['Department_ID'];
        $pid = $row['Program_ID'];

        $sidebar_data[$sid]['type'] = $row['Scholarship_type'];
        $sidebar_data[$sid]['campuses'][$cid]['name'] = $row['Campus'];
        $sidebar_data[$sid]['campuses'][$cid]['departments'][$did]['code'] = $row['Department_code'];
        $sidebar_data[$sid]['campuses'][$cid]['departments'][$did]['programs'][$pid] = $row['Program_code'];
    }
    ?>
 <div id="layoutSidenav">
     <div id="layoutSidenav_nav">
         <nav class="sb-sidenav accordion " id="sidenavAccordion" style="background-color:brown;">
             <div class="sb-sidenav-menu">
                 <div class="nav">
                     <div class="sb-sidenav-menu-heading text-white">Main</div>
                     <a class="nav-link text-white<?= $currentPath === "/admin/dashboard" ? " $activeSidebarLinkClass" : "" ?>" href="/admin/dashboard">
                         <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                         Dashboard
                     </a>
                     <a class="nav-link text-white<?= $currentPath === "/admin/master-files/scholarships" ? "" : " collapsed" ?>" href="#" data-bs-toggle="collapse"
                         data-bs-target="#collapseMaster" aria-expanded="false" aria-controls="collapseMaster">
                         <div class="sb-nav-link-icon"><i class="fas fa-columns text-white"></i></div>
                         Master Files
                         <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down text-white"></i></div>
                     </a>

                     <div class="<?= $currentPath === "/admin/master-files/scholarships" ? "" : " collapsed" ?>" id="collapseMaster" data-bs-parent="#sidenavAccordion">
                         <nav class="sb-sidenav-menu-nested nav">
                             <?php if ($isHeadAdmin): ?>
                                 <a class="nav-link text-white" href="campus_master.php">Campus</a>
                             <?php endif; ?>
                             <a class="nav-link text-white" href="department_master.php">Departments</a>
                             <a class="nav-link text-white" href="program_master.php">Programs</a>
                             <a class="nav-link text-white" href="semester_master.php">Semester</a>
                             <a class="nav-link text-white<?= $currentPath === "/admin/master-files/scholarships" ? " $activeSidebarLinkClass" : "" ?>" href="<?= BASE_URL ?>/admin/master-files/scholarships">Scholarships</a>
                         </nav>
                     </div>


                     <div class="sb-sidenav-menu-heading text-white">Interface</div>


                     <!-- SIDEBAR MENU -->
                     <a class="nav-link collapsed text-white" href="#" data-bs-toggle="collapse" data-bs-target="#collapseLayouts">
                         <div class="sb-nav-link-icon"><i class="fas fa-user-graduate text-white"></i></div>
                         Scholar
                         <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down text-white"></i></div>
                     </a>

                     <div class="collapse" id="collapseLayouts">
                         <nav class="sb-sidenav-menu-nested nav">
                             <a class="nav-link text-white" href="applications.php">
                                 Applications
                             </a>
                             <a class="nav-link text-white" href="scholars.php">
                                 Beneficiaries
                             </a>
                     </div>

                     <!-- Archives -->
                     <a class="nav-link text-white" href="archives.php">
                         <div class="sb-nav-link-icon"><i class="fas fa-archive"></i></div>
                         Archives
                     </a>
                     <div class="sb-sidenav-menu-heading text-white">
                         <i class="fas fa-user me-1"></i> Users
                     </div>
                     <a class="nav-link collapsed text-white" href="#" data-bs-toggle="collapse" data-bs-target="#collapseAccounts" aria-expanded="false" aria-controls="collapseAccounts">
                         <div class="sb-nav-link-icon"><i class="fas fa-users"></i></div>
                         Accounts
                         <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                     </a>
                     <div class="collapse" id="collapseAccounts">
                         <nav class="sb-sidenav-menu-nested nav">
                             <?php if ($isHeadAdmin): ?>
                                 <a class="nav-link text-white" href="Admins.php">
                                     Admin
                                 </a>
                             <?php endif; ?>
                             <a class="nav-link text-white" href="accounts.php">Student</a>
                         </nav>
                     </div>
                 </div>
             </div>
         </nav>
     </div>