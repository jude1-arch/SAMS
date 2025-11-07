<?php

namespace Core\Controllers;

use Core\Renderer;
use Core\Services\ActivityLogService;
use Core\Repositories\UserRepo;
use Exception;

class ActivityLogController
{
    private ActivityLogService $activityLogService;
    private UserRepo $userRepo;

    public function __construct()
    {
        $this->activityLogService = new ActivityLogService();
        $this->userRepo = new UserRepo();
        if (session('user,role') != 'superadmin') {
            errorPage(403);
        }
    }

    public function index()
    {
        $title = "Activity Logs";
        $description = "View and monitor all system activity logs";

        $filterOptions = $this->activityLogService->getFilterOptions();

        $activityStats = $this->activityLogService->getActivityStats();

        Renderer::view("admin/activity-logs/index", [
            "title" => $title,
            "description" => $description,
            "filterOptions" => $filterOptions,
            "activityStats" => $activityStats,
        ], 'private-layout');
    }

    public function getActivityLogs()
    {
        try {
            $request = $_GET;
            $result = $this->activityLogService->getActivityLogs($request);

            header('Content-Type: application/json');
            echo json_encode($result);
        } catch (Exception $e) {
            http_response_code(500);
            header('Content-Type: application/json');
            echo json_encode([
                'error' => 'Failed to fetch activity logs',
                'message' => $e->getMessage()
            ]);
        }
    }

    public function getActivityLogDetails($id)
    {
        try {
            $activityLogRepo = new \Core\Repositories\ActivityLogRepo();
            $activityLog = $activityLogRepo->findOneById((int)$id);

            if (!$activityLog) {
                http_response_code(404);
                header('Content-Type: application/json');
                echo json_encode(['error' => 'Activity log not found']);
                return;
            }

            header('Content-Type: application/json');
            echo json_encode($activityLog);
        } catch (Exception $e) {
            http_response_code(500);
            header('Content-Type: application/json');
            echo json_encode([
                'error' => 'Failed to fetch activity log details',
                'message' => $e->getMessage()
            ]);
        }
    }

    public function getFilterOptions()
    {
        try {
            $filterOptions = $this->activityLogService->getFilterOptions();

            header('Content-Type: application/json');
            echo json_encode($filterOptions);
        } catch (Exception $e) {
            http_response_code(500);
            header('Content-Type: application/json');
            echo json_encode([
                'error' => 'Failed to fetch filter options',
                'message' => $e->getMessage()
            ]);
        }
    }

    public function exportActivityLogs()
    {
        try {
            if (ob_get_level()) {
                ob_end_clean();
            }

            $filters = $_GET;
            $this->activityLogService->logExport('Activity Logs', $filters);

            $filters['length'] = -1;
            $result = $this->activityLogService->getActivityLogs($filters);

            $filename = 'activity_logs_' . date('Y-m-d_H-i-s') . '.csv';
            $csvData = [];

            $csvData[] = [
                'ID',
                'Username',
                'Action',
                'Resource',
                'Resource ID',
                'Description',
                'IP Address',
                'User Agent',
                'Created At'
            ];

            foreach ($result['data'] as $log) {
                $csvData[] = [
                    $log['id'],
                    $log['username'],
                    $log['action'],
                    $log['resource'],
                    $log['resource_id'] ?? '',
                    $log['description'] ?? '',
                    $log['ip_address'] ?? '',
                    $log['user_agent'] ?? '',
                    $log['created_at']
                ];
            }

            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            header('Cache-Control: no-store, no-cache, must-revalidate');
            header('Pragma: no-cache');
            header('Expires: 0');

            $output = fopen('php://output', 'w');

            fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

            foreach ($csvData as $row) {
                fputcsv($output, $row);
            }

            fclose($output);
            exit;
        } catch (Exception $e) {
            if (!headers_sent()) {
                http_response_code(500);
                header('Content-Type: application/json');
            }
            echo json_encode([
                'error' => 'Failed to export activity logs',
                'message' => $e->getMessage()
            ]);
            exit;
        }
    }


    public function cleanupOldLogs()
    {
        try {
            $userRole = session('user,role');
            if (!in_array($userRole, ['superadmin', 'head_admin'])) {
                http_response_code(403);
                header('Content-Type: application/json');
                echo json_encode(['error' => 'Access denied']);
                return;
            }

            $daysToKeep = (int)($_POST['days_to_keep'] ?? 365);
            $deletedCount = $this->activityLogService->cleanupOldLogs($daysToKeep);

            $this->activityLogService->logSystemEvent(
                'LOG_CLEANUP',
                "Cleaned up {$deletedCount} old activity logs (keeping last {$daysToKeep} days)",
                ['deleted_count' => $deletedCount, 'days_kept' => $daysToKeep]
            );

            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'message' => "Successfully deleted {$deletedCount} old activity logs",
                'deleted_count' => $deletedCount
            ]);
        } catch (Exception $e) {
            http_response_code(500);
            header('Content-Type: application/json');
            echo json_encode([
                'error' => 'Failed to cleanup old logs',
                'message' => $e->getMessage()
            ]);
        }
    }
}
