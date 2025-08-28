<?php
require_once getenv("BASE_PATH") . '/loader.php';
helper("err-handler");
config("constants");
helper("path");
helper("flash-message");
helper("err-page-render");
helper("input-sanitizer");
helper("input-validator");

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$currentPath = getCurrentPath($_SERVER);

// if (!empty($_SESSION['admin'])) {
//     if (strpos($currentPath, "/admin/") !== 0 && strpos($currentPath, "/api/") !== 0) {
//         header("Location: /project-csu/admin/dashboard");
//         exit;
//     }
// } elseif (!empty($_SESSION['student'])) {
//     if (strpos($currentPath, "/admin/") === 0) {
//         errorPage(404);
//     }
//     if (strpos($currentPath, "/") !== 0 && strpos($currentPath, "/api/") !== 0) {
//         header("Location: /project-csu");
//         exit;
//     }
// } elseif (
//     empty($_SESSION['username']) &&
//     $currentPath !== "/auth/login" &&
//     $currentPath !== "/api/auth/login" &&
//     $currentPath !== "/project-csu"
// ) {
//     header("Location: /project-csu/auth/login");
// }
