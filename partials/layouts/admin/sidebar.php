 <?php
    $activeSidebarLinkClass = "active-sidebar-link";
    $currentPath = getCurrentPath($_SERVER);

    $isHeadAdmin = $_SESSION['is_head_admin'] ?? false;
    $sessionCampusId = $_SESSION['campus_id'] ?? null;
    ?>
 <div id="layoutSidenav">
     <div id="layoutSidenav_nav" class="sidebar-navigation">
         <nav class="sb-sidenav accordion " id="sidenavAccordion">
             <div class="sb-sidenav-menu">
                 <div class="nav">
                     <div class="sb-sidenav-menu-heading">Main</div>
                     <a class="nav-link<?= $currentPath === "/admin/dashboard" ? " $activeSidebarLinkClass" : "" ?>" href="/admin/dashboard">
                         <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                         Dashboard
                     </a>
                     <a class="nav-link<?= $currentPath === "/admin/master-files/scholarships" ? "" : " collapsed" ?>" href="#" data-bs-toggle="collapse"
                         data-bs-target="#collapseMaster" aria-expanded="false" aria-controls="collapseMaster">
                         <div class="sb-nav-link-icon"><i class="fas fa-columns"></i></div>
                         Master Files
                         <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                     </a>

                     <div class="<?= $currentPath === "/admin/master-files/scholarships" ? "" : " collapsed" ?>" id="collapseMaster" data-bs-parent="#sidenavAccordion">
                         <nav class="sb-sidenav-menu-nested nav m-0">
                             <?php
                                if ($isHeadAdmin) {
                                    partials("layouts/admin/sidebar-link", [
                                        "currentPath" => $currentPath,
                                        "path" => "/admin/campus_master",
                                        "activeSidebarLinkClass" => $activeSidebarLinkClass,
                                        "label" => "Campuses"
                                    ]);
                                }
                                partials("layouts/admin/sidebar-link", [
                                    "currentPath" => $currentPath,
                                    "path" => "/admin/department_master",
                                    "activeSidebarLinkClass" => $activeSidebarLinkClass,
                                    "label" => "Departments"
                                ]);
                                partials("layouts/admin/sidebar-link", [
                                    "currentPath" => $currentPath,
                                    "path" => "/admin/program_master",
                                    "activeSidebarLinkClass" => $activeSidebarLinkClass,
                                    "label" => "Programs"
                                ]);
                                partials("layouts/admin/sidebar-link", [
                                    "currentPath" => $currentPath,
                                    "path" => "/admin/semester_master",
                                    "activeSidebarLinkClass" => $activeSidebarLinkClass,
                                    "label" => "Semester"
                                ]);
                                partials("layouts/admin/sidebar-link", [
                                    "currentPath" => $currentPath,
                                    "path" => "/admin/master-files/scholarships",
                                    "activeSidebarLinkClass" => $activeSidebarLinkClass,
                                    "label" => "Scholarships"
                                ]);
                                ?>
                         </nav>
                     </div>


                     <div class="sb-sidenav-menu-heading">Interface</div>
                     <!-- SIDEBAR MENU -->
                     <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseLayouts">
                         <div class="sb-nav-link-icon"><i class="fas fa-user-graduate"></i></div>
                         Scholar
                         <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                     </a>
                     <div class="<?= $currentPath === "/admin/scholars" || $currentPath === "/admin/applications" ? "" : " collapsed" ?>" id="collapseLayouts">
                         <nav class="sb-sidenav-menu-nested nav m-0">
                             <?php
                                partials("layouts/admin/sidebar-link", [
                                    "currentPath" => $currentPath,
                                    "path" => "/admin/applications",
                                    "activeSidebarLinkClass" => $activeSidebarLinkClass,
                                    "label" => "Applications"
                                ]);
                                partials("layouts/admin/sidebar-link", [
                                    "currentPath" => $currentPath,
                                    "path" => "/admin/scholars",
                                    "activeSidebarLinkClass" => $activeSidebarLinkClass,
                                    "label" => "Beneficiaries"
                                ]);
                                ?>
                     </div>

                     <!-- Archives -->
                     <a class="nav-link" href="archives.php">
                         <div class="sb-nav-link-icon"><i class="fas fa-archive"></i></div>
                         Archives
                     </a>
                     <div class="sb-sidenav-menu-heading">
                         Account Management
                     </div>
                     <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseAccounts" aria-expanded="false" aria-controls="collapseAccounts">
                         <div class="sb-nav-link-icon"><i class="fas fa-users"></i></div>
                         Accounts
                         <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                     </a>
                     <div class="collapse" id="collapseAccounts">
                         <nav class="sb-sidenav-menu-nested nav">
                             <?php if ($isHeadAdmin): ?>
                                 <a class="nav-link" href="Admins.php">
                                     Admin
                                 </a>
                             <?php endif; ?>
                             <a class="nav-link" href="accounts.php">Student</a>
                         </nav>
                     </div>
                 </div>
             </div>
         </nav>
     </div>