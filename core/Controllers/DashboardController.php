<?php

namespace Core\Controllers;

use Core\Middlewares\AdminAuthGuard;
use Core\Renderer;

class DashboardController
{
    public function dashboard()
    {
        $authGuard = new AdminAuthGuard();
        if (!$authGuard->check()) {
            header("Location: " . BASE_URL . "/auth/login");
            exit;
        }
        $title = "Dashboard";
        $description = "Overview of key scholarship stats and recent activities.";
        Renderer::view("admin/dashboard/dashboard", [
            "title" => $title,
            "description" => $description,
        ], 'private-layout', ['admin/dashboard/index']);
    }
}
