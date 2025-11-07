<?php

namespace Core\Controllers;

use Core\Middlewares\AdminAuthGuard;
use Core\Renderer;
use Core\Repositories\InAppNotificationRepo;
use Core\Services\RejectedService;

class RejectedController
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
        $title = "Rejected Applications";
        $jsFile = 'index';
        if ($this->userRole === 'campus_admin') {
            $description = "View rejected student scholarship applications";
            $jsFile = 'index.campus.admin';
            $scholarships = (new \Core\Services\ScholarshipService())->getAllScholarshipsIdNameByCampusId($this->campusId);
            $departments = (new \Core\Services\DepartmentService())->selectUniqueCodesByCampusId($this->campusId);
            $programs = (new \Core\Services\ProgramService())->selectUniqueCodesByCampusId($this->campusId);
        } else {
            $description = "Rejected student scholarship applications";
            $campuses = (new \Core\Services\CampusService())->getAllCampuses();
            $scholarships = (new \Core\Services\ScholarshipService())->getAllScholarshipsIdName();
            $departments = (new \Core\Services\DepartmentService())->selectUniqueCodes();
            $programs = (new \Core\Services\ProgramService())->selectUniqueCodes();
        }
        $csrfController = new CsrfController();
        $csrfToken = $csrfController->generateCsrfToken();

        if (!empty($_GET['notif'])) {
            $notifId = $_GET['notif'];
            $inAppNotifRepo = new InAppNotificationRepo();
            $inAppNotifRepo->updateToRead($notifId);
            header('Location: ' . BASE_URL . '/admin/scholarship-management/rejected');
        }
        Renderer::view("admin/rejected/index", [
            "title" => $title,
            "description" => $description,
            "csrfToken" => $csrfToken['csrfToken'],
            "campuses" => $campuses ?? [],
            "scholarships" => $scholarships ?? [],
            "departments" => $departments ?? [],
            "programs" => $programs ?? [],
        ], 'private-layout', ["admin/rejected/$jsFile"]);
    }

    public function getRejectedApplications()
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
        $applicationType = $_GET['applicationType'] ?? 0;
        $scholarshipId = $_GET['scholarshipId'] ?? 0;
        $campusId = $_GET['campus'] ?? 0;
        $departmentId = $_GET['department'] ?? 0;
        $programId = $_GET['program'] ?? 0;

        $rejectedService = new RejectedService();
        if ($this->userRole === 'campus_admin') {
            $data = $rejectedService->getRejectedsByCampusId($page, $limit, $search, $sortColumn, $sortOrder, $this->campusId);
        } else {
            $data = $rejectedService->getRejectedApplications($page, $limit, $search, $sortColumn, $sortOrder, $applicationType, $scholarshipId, $campusId, $departmentId, $programId);
        }

        header('Content-Type: application/json');
        echo json_encode($data);
    }


    public function getRejectedDetail($id)
    {
        $authGuard = new AdminAuthGuard();
        if (!$authGuard->hasAccess()) {
            http_response_code(403);
            echo json_encode([
                "error" => "You are not allowed to access this resource"
            ]);
            exit;
        }
        $rejectedService = new RejectedService();
        $rejectedDetail = $rejectedService->getRejectedDetail($id);
        header('Content-Type: application/json');
        echo json_encode([
            "success" => true,
            "detail" => $rejectedDetail
        ]);
    }
}
