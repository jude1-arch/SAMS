<?php
$userProfile = session('user,profile');
if ($userProfile) {
    $role = str_replace("_", " ", session('user,role'));
    $fullname = implode(" ", [$userProfile['firstName'], $userProfile['middleName'], $userProfile['lastName']]);
    $avatar = substr($userProfile['firstName'], 0, 1) . substr($userProfile['lastName'], 0, 1);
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