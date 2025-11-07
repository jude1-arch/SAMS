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
        if (session('user,role') === 'campus_admin') {
            $campusId = session('user,campus_id');
            $departments = (new \Core\Services\DepartmentService())->selectUniqueCodesByCampusId($campusId);
        } else {
            $departments = (new \Core\Services\DepartmentService())->selectUniqueCodes();
        }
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
            "departments" => $departments
        ], 'private-layout', ['admin/dashboard/index']);
    }

    public function getMonthlyApplications()
    {
        $applicationRepo = new \Core\Repositories\ApplicationRepo();
        echo json_encode($applicationRepo->getMonthlyApplicationsCountByCurrentSemId());
    }

    public function getApplicationStatusDistribution()
    {
        $applicationRepo = new \Core\Repositories\ApplicationRepo();
        echo json_encode($applicationRepo->getApplicationsCountByStatusAndSemesterId());
    }

    public function getScholarshipTypeDistribution()
    {
        $applicationRepo = new \Core\Repositories\ApplicationRepo();
        echo json_encode($applicationRepo->getApplicationsCountByTypeAndSemesterId());
    }

    public function getScholarYearLevelPerDepartmentDistribution()
    {
        $applicationRepo = new \Core\Repositories\ApplicationRepo();
        $departmentFilter = $_GET['departments'] ?? [];
        if (!is_array($departmentFilter)) {
            $departmentFilter = [];
        }
        $results = $applicationRepo->getBeneficiariesCountBySemesterIdGroupedByYearLevelAndDepartment($departmentFilter);
        $departments = [];
        foreach ($results as $row) {
            $dept = $row['department_code'];
            if (!in_array($dept, $departments)) {
                $departments[] = $dept;
            }
        }
        sort($departments);

        $yearLevels = ['1st', '2nd', '3rd', '4th', 'Graduate'];
        $colors = [
            '1st' => '#3b82f6',
            '2nd' => '#10b981',
            '3rd' => '#f59e0b',
            '4th' => '#ef4444',
            'Graduate' => '#8b5cf6'
        ];

        $dataByYear = [];
        foreach ($yearLevels as $year) {
            foreach ($departments as $dept) {
                $dataByYear[$year][$dept] = 0;
            }
        }

        foreach ($results as $row) {
            $year = $row['student_year_level'];
            $dept = $row['department_code'];
            $total = (int) $row['total'];

            if (isset($dataByYear[$year][$dept])) {
                $dataByYear[$year][$dept] = $total;
            }
        }

        $chartData = [
            'labels' => $departments,
            'datasets' => []
        ];

        foreach ($yearLevels as $year) {
            $dataset = [
                'label' => $year . ($year === 'Graduate' ? '' : ' Year'),
                'data' => [],
                'backgroundColor' => $colors[$year] ?? '#ccc'
            ];

            foreach ($departments as $dept) {
                $dataset['data'][] = $dataByYear[$year][$dept];
            }

            $chartData['datasets'][] = $dataset;
        }
        echo json_encode($chartData);
    }
}
