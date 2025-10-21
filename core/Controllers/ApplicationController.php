<?php

namespace Core\Controllers;

use Core\Middlewares\AdminAuthGuard;
use Core\Renderer;
use Core\Repositories\InAppNotificationRepo;
use Core\Services\ApplicationService;

class ApplicationController
{
    private $userRole = null;
    private $campusId = 0;
    public function __construct()
    {
        $this->userRole = session('user,role');
        $this->campusId = session('user,campus_id');
    }
    public function index()
    {
        $authGuard = new AdminAuthGuard();
        if (!$authGuard->check()) {
            header("Location: " . BASE_URL . "/auth/login");
            exit;
        }
        $title = "Applications";
        $jsFile = 'index';
        if ($this->userRole === 'campus_admin') {
            $description = "Review, approve, or reject student scholarship applications";
            $jsFile = 'index.campus.admin';
        } else {
            $description = "Student scholarship applications";
        }
        $csrfController = new CsrfController();
        $csrfToken = $csrfController->generateCsrfToken();

        if (!empty($_GET['notif'])) {
            $notifId = $_GET['notif'];
            $inAppNotifRepo = new InAppNotificationRepo();
            $inAppNotifRepo->updateToRead($notifId);
            header('Location: ' . BASE_URL . '/admin/scholarship-management/applications');
        }
        Renderer::view("admin/applications/index", [
            "title" => $title,
            "description" => $description,
            "csrfToken" => $csrfToken['csrfToken']
        ], 'private-layout', ["admin/applications/$jsFile"]);
    }

    public function getApplications()
    {
        $authGuard = new AdminAuthGuard();
        if (!$authGuard->hasAccess()) {
            http_response_code(403);
            echo json_encode([
                "error" => "You are not allowed to access this resource"
            ]);
            exit;
        }
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 0;
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
        $search = $_GET['search'] ?? '';
        $sortColumn = $_GET['sortColumn'] ?? 'name';
        $sortOrder = $_GET['sortOrder'] ?? 'desc';  

        $applicationService = new ApplicationService();
        if ($this->userRole === 'campus_admin') {
            $data = $applicationService->getApplicationsByCampusId($page, $limit, $search, $sortColumn, $sortOrder, $this->campusId);
        } else {
            $data = $applicationService->getApplications($page, $limit, $search, $sortColumn, $sortOrder);
        }

        header('Content-Type: application/json');
        echo json_encode($data);
    }


    public function getApplicationDetail($id)
    {
        $authGuard = new AdminAuthGuard();
        if (!$authGuard->hasAccess()) {
            http_response_code(403);
            echo json_encode([
                "error" => "You are not allowed to access this resource"
            ]);
            exit;
        }
        $applicationService = new ApplicationService();
        $applicationDetial = $applicationService->getApplicationDetail($id);
        header('Content-Type: application/json');
        echo json_encode([
            "success" => true,
            "detail" => $applicationDetial
        ]);
    }

    public function approveApplication(int $id)
    {
        $authGuard = new AdminAuthGuard();
        if (!$authGuard->hasAccess()) {
            http_response_code(403);
            echo json_encode([
                "error" => "You don't have the privilege to approve this application"
            ]);
            exit;
        }
        $applicationService = new ApplicationService();
        $approved = $applicationService->approveApplication($id);
        echo json_encode([
            "success" => true,
            "message" => $approved ? "Application successfully approved" : "No changes has been saved",
        ]);
    }

    public function rejectApplication(int $id)
    {
        $authGuard = new AdminAuthGuard();
        if (!$authGuard->hasAccess()) {
            http_response_code(403);
            echo json_encode([
                "error" => "You don't have the privilege to approve this application"
            ]);
            exit;
        }
        $rawData = file_get_contents("php://input");

        $data = json_decode($rawData, true);
        $remarks = trim($data['remarks'] ?? "");
        if (empty($remarks)) {
            http_response_code(422);
            echo json_encode([
                "success" => false,
                "error" => "You need to type in your remarks/reason",
            ]);
            exit;
        } else if (strlen($remarks) > 255) {
            http_response_code(422);
            echo json_encode([
                "success" => false,
                "error" => "Remarks/reason should not be more than 255 characters in length",
            ]);
            exit;
        }
        $applicationService = new ApplicationService();
        $rejected = $applicationService->rejectApplication($id, $remarks);
        echo json_encode([
            "success" => true,
            "message" => $rejected ? "Application successfully rejected" : "No changes has been saved",
        ]);
    }
}
