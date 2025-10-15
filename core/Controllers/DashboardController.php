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
        $applicationRepo = new \Core\Repositories\ApplicationRepo();
        $dashboardStats = $applicationRepo->getDashboardStats();
        $dashboardStats = [
            'total_applications' => $dashboardStats['total_applications'] ?? 0,
            'approved_scholars' => $dashboardStats['approved_scholars'] ?? 0,
            'pending_applications' => $dashboardStats['pending_applications'] ?? 0,
            'rejected_applications' => $dashboardStats['rejected_applications'] ?? 0,
        ];
        Renderer::view("admin/dashboard/dashboard", [
            "title" => $title,
            "description" => $description,
            "dashboardStats" => $dashboardStats,
        ], 'private-layout', ['admin/dashboard/index']);
    }
}
