<?php
partials("layouts/admin-head", ['title' => $title ?? null]);
$userProfile = session('user,profile');
$role = str_replace("_", " ", session('user,role'));
$fullname = implode(" ", [$userProfile['firstName'], $userProfile['middleName'], $userProfile['lastName']]);
$avatar = substr($userProfile['firstName'], 0, 1) . substr($userProfile['lastName'], 0, 1);
$campus = session('user,campus');
partials("layouts/admin-navbar", ['avatar' => $avatar, "inAppNotifications" => $inAppNotifications]);
partials("layouts/admin-sidebar", ['fullname' => $fullname, 'role' => $role, 'avatar' => $avatar, 'campus' => $campus]);

?>
<main id="mainContent" class="fixed top-[64px] left-[250px] w-full h-full overflow-auto p-8 pb-0 bg-gray-100 z-0 duration-300" style="max-height: calc(100vh - 109px); max-width: calc(100% - 250px);">
    <div class="pb-4 border-b">
        <h1 class="text-xl text-slate-700"><?= $title ?></h1>
        <span class="text-slate-600 text-sm"><?= $description ?></span>
    </div>
    <?php include $viewFile ?>
</main>
<footer id="mainFooter" class="absolute bottom-0 left-[250px] h-[45px] border-t w-full flex items-center justify-between px-4 z-[-1] duration-300" style="max-width: calc(100% - 250px);">
    <p class="text-slate-600"><?= APP_NAME ?></p>
    <small class="text-slate-600">&copy; 2025. All rights reserved.</small>
</footer>

<?php
partials("layouts/admin-footer", $jsFiles);
?>