<?php

namespace Core\Controllers;

use Core\Middlewares\AdminAuthGuard;
use Core\Renderer;
use Core\Repositories\InAppNotificationRepo;
use Core\Services\BeneficiaryService;

class BeneficiaryController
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
        $title = "Beneficiaries";
        $jsFile = 'index';
        if ($this->userRole === 'campus_admin') {
            $description = "View approved student scholarship applications";
            $jsFile = 'index.campus.admin';
        } else {
            $description = "Approved student scholarship applications";
        }
        $csrfController = new CsrfController();
        $csrfToken = $csrfController->generateCsrfToken();

        if (!empty($_GET['notif'])) {
            $notifId = $_GET['notif'];
            $inAppNotifRepo = new InAppNotificationRepo();
            $inAppNotifRepo->updateToRead($notifId);
            header('Location: ' . BASE_URL . '/admin/scholarship-management/beneficiaries');
        }
        Renderer::view("admin/beneficiaries/index", [
            "title" => $title,
            "description" => $description,
            "csrfToken" => $csrfToken['csrfToken']
        ], 'private-layout', ["admin/beneficiaries/$jsFile"]);
    }

    public function getBeneficiaries()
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

        $beneficiaryService = new BeneficiaryService();
        if ($this->userRole === 'campus_admin') {
            $data = $beneficiaryService->getBeneficiarysByCampusId($page, $limit, $search, $sortColumn, $sortOrder, $this->campusId);
        } else {
            $data = $beneficiaryService->getBeneficiaries($page, $limit, $search, $sortColumn, $sortOrder);
        }

        header('Content-Type: application/json');
        echo json_encode($data);
    }


    public function getBeneficiaryDetail($id)
    {
        $authGuard = new AdminAuthGuard();
        if (!$authGuard->hasAccess()) {
            http_response_code(403);
            echo json_encode([
                "error" => "You are not allowed to access this resource"
            ]);
            exit;
        }
        $beneficiaryService = new BeneficiaryService();
        $beneficiaryDetail = $beneficiaryService->getBeneficiaryDetail($id);
        header('Content-Type: application/json');
        echo json_encode([
            "success" => true,
            "detail" => $beneficiaryDetail
        ]);
    }
}
