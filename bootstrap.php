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

if (!empty($_SESSION['admin'])) {
    if (strpos($currentPath, "/project-csu/admin/") !== 0 && strpos($currentPath, "/project-csu/api/") !== 0) {
        header("Location: /admin/dashboard");
        exit;
    }
} elseif (!empty($_SESSION['student'])) {
    if (strpos($currentPath, "/project-csu/admin/") === 0) {
        errorPage(404);
    }
    if (strpos($currentPath, "/project-csu/") !== 0 && strpos($currentPath, "/project-csu/api/") !== 0) {
        header("Location: /");
        exit;
    }
} elseif (
    empty($_SESSION['username']) &&
    $currentPath !== "/project-csu/auth/login" &&
    $currentPath !== "/project-csu/api/auth/login" &&
    $currentPath !== "/project-csu/"
) {
    header("Location: /auth/login");
}
