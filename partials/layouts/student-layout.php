<?php
$userProfile = session('user,profile');
if ($userProfile) {
    $role = str_replace("_", " ", session('user,role'));
    $fullname = implode(" ", [$userProfile['firstName'], $userProfile['middleName'], $userProfile['lastName']]);
    $avatar = "<img src='" . BASE_URL . "/uploads/avatars/" . ($userProfile['photo_avatar'] ? htmlspecialchars($userProfile['photo_avatar']) : 'default-avatar.svg') . "' alt='Avatar' onerror=\"this.onerror=null; this.src='" . BASE_URL . "/uploads/avatars/default-avatar.svg'\" class='h-full w-full object-cover rounded-full'>";
    $campus = session('user,campus');
}
partials("layouts/student-head", ['title' => $title ?? null]);
?>
<main class="">
    <?php partials("layouts/student-navbar", ["avatar" => $avatar ?? "", "inAppNotifications" => $inAppNotifications ?? []]) ?>
    <?php include $viewFile ?>
</main>
<?php
partials("layouts/footer", $jsFiles);
?>