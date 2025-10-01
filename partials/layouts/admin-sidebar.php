<?php
$currentPath = getCurrentPath($_SERVER);
?>

<aside class="fixed top-[64px] left-0 w-[250px] h-full border overflow-auto pb-4" style="max-height: calc(100vh - 64px);">
    <div
        class="flex items-center justify-center flex-col px-5 py-3 border-b mb-2">
        <span class="flex items-center justify-center font-extrabold rounded-full p-2 bg-black/10 h-12 w-12 text-lg text-neutral-900"><?= $avatar ?></span>
        <a href="<?= BASE_URL ?>/admin/profile" class="mt-3 text-blue-600 hover:underline-offset-4 hover:underline decoration-dotted"><?= $fullname ?></a>
        <small><?= ucwords($role) . ($campus ? ' - ' . $campus : '') ?></small>
    </div>
    <a
        href="<?= BASE_URL ?>/admin/dashboard"
        class="w-full flex gap-4 items-center px-5 py-2 hover:bg-primary/10 duration-300
        <?= $currentPath === "/admin/dashboard" ? " bg-primary/10 font-bold text-primary border-r-4 border-primary" : "" ?>
    ">
        <i class="fi fi-tr-dashboard-monitor pt-1"></i> Dashboard
    </a>

    <p class="uppercase text-slate-500 p-4 font-semibold text-sm">Master Files</p>
    <?php if (session('user,role') === 'head_admin'): ?>
        <a
            href="<?= BASE_URL ?>/admin/master-files/campuses"
            class="w-full flex gap-4 items-center px-5 py-2 hover:bg-primary/10 duration-300
        <?= $currentPath === "/admin/master-files/campuses" ? " bg-primary/10 font-bold text-primary border-r-4 border-primary" : "" ?>
    ">
            <i class="fi fi-tr-government-flag pt-1"></i> Campuses
        </a>
    <?php endif ?>
    <a
        href="<?= BASE_URL ?>/admin/master-files/departments"
        class="w-full flex gap-4 items-center px-5 py-2 hover:bg-primary/10 duration-300
        <?= $currentPath === "/admin/master-files/departments" ? " bg-primary/10 font-bold text-primary border-r-4 border-primary" : "" ?>
    ">
        <i class="fi fi-tr-building-user pt-1"></i> Departments
    </a>
    <a
        href="<?= BASE_URL ?>/admin/master-files/programs"
        class="w-full flex gap-4 items-center px-5 py-2 hover:bg-primary/10 duration-300
        <?= $currentPath === "/admin/master-files/programs" ? " bg-primary/10 font-bold text-primary border-r-4 border-primary" : "" ?>
    ">
        <i class="fi fi-tr-book-open-cover pt-1"></i> Programs
    </a>
    <a
        href="<?= BASE_URL ?>/admin/master-files/semesters"
        class="w-full flex gap-4 items-center px-5 py-2 hover:bg-primary/10 duration-300
        <?= $currentPath === "/admin/master-files/semesters" ? " bg-primary/10 font-bold text-primary border-r-4 border-primary" : "" ?>
    ">
        <i class="fi fi-tr-calendar-days pt-1"></i> Semesters
    </a>
    <a
        href="<?= BASE_URL ?>/admin/master-files/scholarship-listings"
        class="w-full flex gap-4 items-center px-5 py-2 hover:bg-primary/10 duration-300
        <?= $currentPath === "/admin/master-files/scholarship-listings" ? " bg-primary/10 font-bold text-primary border-r-4 border-primary" : "" ?>
    ">
        <i class="fi fi-tr-features pt-1"></i> Scholarship Listings
    </a>

    <p class="uppercase text-slate-500 p-4 font-semibold text-sm">Scholarship Management</p>
    <a
        href="<?= BASE_URL ?>/admin/scholarship-management/applications"
        class="w-full flex gap-4 items-center px-5 py-2 hover:bg-primary/10 duration-300
        <?= $currentPath === "/admin/scholarship-management/applications" ? " bg-primary/10 font-bold text-primary border-r-4 border-primary" : "" ?>
    ">
        <i class="fi fi-tr-ballot pt-1"></i> Applications
    </a>
    <a
        href="<?= BASE_URL ?>/admin/scholarship-management/beneficiaries"
        class="w-full flex gap-4 items-center px-5 py-2 hover:bg-primary/10 duration-300
        <?= $currentPath === "/admin/scholarship-management/beneficiaries" ? " bg-primary/10 font-bold text-primary border-r-4 border-primary" : "" ?>
    ">
        <i class="fi fi-tr-graduation-cap pt-1"></i> Beneficiaries
    </a>
    <a
        href="<?= BASE_URL ?>/admin/scholarship-management/rejected"
        class="w-full flex gap-4 items-center px-5 py-2 hover:bg-primary/10 duration-300
        <?= $currentPath === "/admin/scholarship-management/rejected" ? " bg-primary/10 font-bold text-primary border-r-4 border-primary" : "" ?>
    ">
        <i class="fi fi-tr-circle-xmark pt-1"></i> Rejected Applications
    </a>

    <p class="uppercase text-slate-500 p-4 font-semibold text-sm">User Management</p>
    <?php if (session('user,role') === 'head_admin'): ?>
        <a
            href="<?= BASE_URL ?>/admin/user-management/campus-admins"
            class="w-full flex gap-4 items-center px-5 py-2 hover:bg-primary/10 duration-300
        <?= $currentPath === "/admin/user-management/campus-admins" ? " bg-primary/10 font-bold text-primary border-r-4 border-primary" : "" ?>
    ">
            <i class="fi fi-tr-user-shield pt-1"></i> Campus Admins
        </a>
    <?php endif ?>
    <a
        href="<?= BASE_URL ?>/admin/user-management/students"
        class="w-full flex gap-4 items-center px-5 py-2 hover:bg-primary/10 duration-300
        <?= $currentPath === "/admin/user-management/students" ? " bg-primary/10 font-bold text-primary border-r-4 border-primary" : "" ?>
    ">
        <i class="fi fi-tr-student pt-1"></i> Students
    </a>

    <p class="uppercase text-slate-500 p-4 font-semibold text-sm">reports</p>
    <a
        href="<?= BASE_URL ?>/admin/reports/summary-report"
        class="w-full flex gap-4 items-center px-5 py-2 hover:bg-primary/10 duration-300
        <?= $currentPath === "/admin/reports/summary-report" ? " bg-primary/10 font-bold text-primary border-r-4 border-primary" : "" ?>
    ">
        <i class="fi fi-tr-chart-histogram pt-1"></i> Summary Report
    </a>
    <a
        href="<?= BASE_URL ?>/admin/reports/indicators"
        class="w-full flex gap-4 items-center px-5 py-2 hover:bg-primary/10 duration-300
        <?= $currentPath === "/admin/reports/indicators" ? " bg-primary/10 font-bold text-primary border-r-4 border-primary" : "" ?>
    ">
        <i class="fi fi-tr-stats pt-1"></i> Indicators
    </a>
    <a
        href="<?= BASE_URL ?>/admin/reports/list-of-scholars"
        class="w-full flex gap-4 items-center px-5 py-2 hover:bg-primary/10 duration-300
        <?= $currentPath === "/admin/reports/list-of-scholars" ? " bg-primary/10 font-bold text-primary border-r-4 border-primary" : "" ?>
    ">
        <i class="fi fi-tr-member-list pt-1"></i> List of Scholars
    </a>
</aside>