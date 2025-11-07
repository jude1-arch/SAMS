<?php

namespace Core\Controllers;

use Core\Middlewares\AdminAuthGuard;
use Core\Renderer;
use Core\Services\ActivityLogService;
use Core\Services\SemesterService;

class SemesterController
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
        $title = "Semesters";
        $jsFile = 'index';
        $years = null;
        if ($this->userRole === 'head_admin') {
            $description = "Manage academic terms and schedules";
            $jsFile = 'index.campus.admin';
            $lastYearsDate = strtotime('-1 year');
            $lastYear = date('Y', $lastYearsDate);
            $maxYear = date('Y', strtotime('+10 years', $lastYearsDate));
            $years = [];
            for ($i = $lastYear; $i <= $maxYear; $i++) {
                $years[] = (int)$i;
            }
        } else {
            $description = "Academic terms and schedules";
        }
        $csrfController = new CsrfController();
        $csrfToken = $csrfController->generateCsrfToken();

        Renderer::view("admin/semesters/index", [
            "title" => $title,
            "description" => $description,
            "csrfToken" => $csrfToken['csrfToken'],
            "years" => $years
        ], 'private-layout', ["admin/semesters/$jsFile"]);
    }

    public function getSemesters()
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

        $semesterService = new SemesterService();
        $data = $semesterService->getSemesters($page, $limit, $search, $sortColumn, $sortOrder);

        header('Content-Type: application/json');
        echo json_encode($data);
    }

    public function createSemester()
    {
        $authGuard = new AdminAuthGuard();
        if (!$authGuard->hasAccess() && $this->userRole !== 'head_admin') {
            http_response_code(403);
            echo json_encode([
                "error" => "You don't have the privilege to create a semester"
            ]);
            exit;
        }
        $semester = trim($_POST['semester'] ?? "");
        $startYear = trim($_POST['start-year'] ?? "");
        $endYear = trim($_POST['end-year'] ?? "");

        $this->validateFields($semester, $startYear, $endYear);

        $semesterService = new SemesterService();
        $semesterService->createSemester($semester, $startYear, $endYear);
        echo json_encode([
            "success" => true,
            "message" => "Semester successfully created",
        ]);
    }

    public function getSemesterById($id)
    {
        $authGuard = new AdminAuthGuard();
        if (!$authGuard->hasAccess()) {
            http_response_code(403);
            echo json_encode([
                "error" => "You are not allowed to access this resource"
            ]);
            exit;
        }
        $campusService = new SemesterService();

        $data = $campusService->getSemesterById($id);

        header('Content-Type: application/json');
        echo json_encode($data);
    }

    public function updateSemester($id)
    {
        $authGuard = new AdminAuthGuard();
        if (!$authGuard->hasAccess() && $this->userRole !== 'head_admin') {
            http_response_code(403);
            echo json_encode([
                "error" => "You don't have the privilege to update this semester"
            ]);
            exit;
        }

        $rawData = file_get_contents("php://input");

        $data = json_decode($rawData, true);
        $semester = trim($data['e-semester'] ?? "");
        $startYear = trim($data['e-start-year'] ?? "");
        $endYear = trim($data['e-end-year'] ?? "");

        $this->validateFields($semester, $startYear, $endYear, "e-");
        $semesterService = new SemesterService();
        $updated = $semesterService->updateSemester($semester, $startYear, $endYear, $id);
        echo json_encode([
            "success" => true,
            "message" => $updated ? "Semester successfully updated" : "No changes has been saved",
        ]);
    }

    public function activateSemester($id)
    {
        $authGuard = new AdminAuthGuard();
        if (!$authGuard->hasAccess() && $this->userRole !== 'head_admin') {
            http_response_code(403);
            echo json_encode([
                "error" => "You don't have the privilege to activate this semester"
            ]);
            exit;
        }
        $semesterService = new SemesterService();
        $deleted = $semesterService->activateSemester($id);
        $activityLogService = new ActivityLogService();
        $activityLogService->logUpdate('SEMESTER ACTIVATED', $id);
        echo json_encode([
            "success" => true,
            "message" => $deleted ? "Semester successfully activated" : "No changes has been saved",
        ]);
    }

    private function validateFields(string $semester, string $startYear, string $endYear, string $suffix = "")
    {
        $fieldErrors = [];
        if (empty($semester) || empty($startYear) || empty($endYear)) {
            if (empty($semester)) {
                $fieldErrors[$suffix . 'semester-err'] = "Semester is required";
            } else if ($semester !== '1st' || $semester !== '2nd') {
                $fieldErrors[$suffix . 'semester-err'] = "Invalid selected semester";
            }
            if (empty($startYear)) {
                $fieldErrors[$suffix . 'start-year-err'] = "Start Year is required";
            }
            if (empty($endYear)) {
                $fieldErrors[$suffix . 'end-year-err'] = "End Year is required";
            }
        }
        if (!empty($startYear) && !empty($endYear) && $startYear === $endYear) {
            $fieldErrors[$suffix . 'start-year-err'] = "Start Year cannot be the same as End Year";
            $fieldErrors[$suffix . 'end-year-err'] = "End Year cannot be the same as Start Year";
        } else  if (!empty($startYear) && !empty($endYear) && $startYear > $endYear) {
            $fieldErrors[$suffix . 'start-year-err'] = "Start Year cannot be greater than End Year";
            $fieldErrors[$suffix . 'end-year-err'] = "End Year cannot be less than Start Year";
        }
        if (count($fieldErrors) > 0) {
            http_response_code(422);
            echo json_encode([
                "success" => false,
                "error" => "Validation error. Please check your form and try again",
                "field_errors" => $fieldErrors,
            ]);
            exit;
        }
    }
}
