<?php

namespace Core\Controllers;

use Core\Middlewares\AdminAuthGuard;
use Core\Renderer;
use Core\Services\CampusService;
use Core\Services\DepartmentService;
use Core\Services\ProgramService;

class ProgramController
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
        $title = "Programs";
        $jsFile = 'index';
        if ($this->userRole === 'campus_admin') {
            $description = "Manage degree programs and related courses";
            $jsFile = 'index.campus.admin';
            $departmentService = new DepartmentService();
            $departments = $departmentService->selectAllByCampusId($this->campusId);
        } else {
            $description = "Degree programs and related courses";
            $departments = (new DepartmentService())->selectUniqueCodes();
            $campuses = (new CampusService())->getAllCampuses();
        }
        $csrfController = new CsrfController();
        $csrfToken = $csrfController->generateCsrfToken();

        Renderer::view("admin/programs/index", [
            "title" => $title,
            "description" => $description,
            "csrfToken" => $csrfToken['csrfToken'],
            "departments" => $departments,
            "campuses" => $campuses ?? null,
        ], 'private-layout', ["admin/programs/$jsFile"]);
    }

    public function getPrograms()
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
        $campusId = $_GET['campusId'] ?? 0;
        $departmentCode = $_GET['departmentCode'] ?? '';

        $programService = new ProgramService();
        if ($this->userRole === 'campus_admin') {
            $data = $programService->getProgramsByCampusId($page, $limit, $search, $sortColumn, $sortOrder, $this->campusId);
        } else {
            $data = $programService->getPrograms($page, $limit, $search, $sortColumn, $sortOrder, $campusId, $departmentCode);
        }

        header('Content-Type: application/json');
        echo json_encode($data);
    }

    public function createProgram()
{
    $authGuard = new AdminAuthGuard();
    
    // Check if the user has the required access
    if (!$authGuard->hasAccess() && $this->userRole !== 'campus_admin') {
        http_response_code(403);
        echo json_encode([
            "error" => "You don't have the privilege to create a program"
        ]);
        exit;
    }

    $department = trim($_POST['department'] ?? "");
    $code = trim($_POST['code']);
    $description = trim($_POST['description']);
    $fieldErrors = [];

    // Validate department
    if (empty($department)) {
        $fieldErrors['department-err'] = "Department is required";
    } else {
        $departmentService = new DepartmentService();
        $departments = $departmentService->selectAllByCampusId($this->campusId);
        if (!in_array($department, array_map(
            fn($e) => $e->id,
            $departments
        ))) {
            $fieldErrors['department-err'] = "Invalid selected department";
        }
    }

    // Validate Program Code and Description (must not contain any numbers)
    if (empty($code)) {
        $fieldErrors['code-err'] = "Program Code is required";
    } else if (strlen($code) > 50) {
        $fieldErrors['code-err'] = "Program Code cannot exceed 50 characters";
    } else if (preg_match('/\d/', $code)) {  // Check if Program Code contains any numbers
        $fieldErrors['code-err'] = "Program Code cannot contain any numbers";
    }

    if (empty($description)) {
        $fieldErrors['description-err'] = "Program Description is required";
    } else if (strlen($description) > 100) {
        $fieldErrors['description-err'] = "Program Description cannot exceed 100 characters";
    } else if (preg_match('/\d/', $description)) {  // Check if Program Description contains any numbers
        $fieldErrors['description-err'] = "Program Description cannot contain any numbers";
    }

    // If there are any validation errors, return them
    if (count($fieldErrors) > 0) {
        http_response_code(422);
        echo json_encode([
            "success" => false,
            "error" => "Validation error. Please check your form and try again",
            "field_errors" => $fieldErrors,
        ]);
        exit;
    }

    // If validation passes, create the program
    $programService = new ProgramService();
    $programService->createProgram($code, $description, $department);

    echo json_encode([
        "success" => true,
        "message" => "Program successfully created",
    ]);
}




    public function getProgramById($id)
    {
        $authGuard = new AdminAuthGuard();
        if (!$authGuard->hasAccess()) {
            http_response_code(403);
            echo json_encode([
                "error" => "You are not allowed to access this resource"
            ]);
            exit;
        }
        $campusService = new ProgramService();

        $data = $campusService->getProgramById($id);

        header('Content-Type: application/json');
        echo json_encode($data);
    }

    public function updateProgram($id)
{
    $authGuard = new AdminAuthGuard();
    
    // Check if the user has the required access
    if (!$authGuard->hasAccess() && $this->userRole !== 'campus_admin') {
        http_response_code(403);
        echo json_encode([
            "error" => "You don't have the privilege to update this program"
        ]);
        exit;
    }

    $rawData = file_get_contents("php://input");
    $data = json_decode($rawData, true);
    $department = $data['e-department'] ?? "";
    $code = trim($data['e-code']);
    $description = trim($data['e-description']);
    $fieldErrors = [];

    // Validate department
    if (empty($department)) {
        $fieldErrors['e-department-err'] = "Department is required";
    } else {
        $departmentService = new DepartmentService();
        $departments = $departmentService->selectAllByCampusId($this->campusId);
        if (!in_array($department, array_map(
            fn($e) => $e->id,
            $departments
        ))) {
            $fieldErrors['e-department-err'] = "Invalid selected department";
        }
    }

    // Validate Program Code and Description (must not contain any numbers)
    if (empty($code)) {
        $fieldErrors['e-code-err'] = "Program Code is required";
    } else if (strlen($code) > 100) {
        $fieldErrors['e-code-err'] = "Program Code cannot exceed 100 characters";
    } else if (preg_match('/\d/', $code)) {  // Check if Program Code contains any numbers
        $fieldErrors['e-code-err'] = "Program Code cannot contain any numbers";
    }

    if (empty($description)) {
        $fieldErrors['e-description-err'] = "Program Description is required";
    } else if (strlen($description) > 255) {
        $fieldErrors['e-description-err'] = "Program Description cannot exceed 255 characters";
    } else if (preg_match('/\d/', $description)) {  // Check if Program Description contains any numbers
        $fieldErrors['e-description-err'] = "Program Description cannot contain any numbers";
    }

    // If there are any validation errors, return them
    if (count($fieldErrors) > 0) {
        http_response_code(422);
        echo json_encode([
            "success" => false,
            "error" => "Validation error. Please check your form and try again",
            "field_errors" => $fieldErrors,
        ]);
        exit;
    }

    // If validation passes, update the program
    $programService = new ProgramService();
    $updated = $programService->updateProgram($id, $code, $description, $department);

    echo json_encode([
        "success" => true,
        "message" => $updated ? "Program successfully updated" : "No changes have been saved",
    ]);
}



    public function deleteProgram($id)
    {
        $authGuard = new AdminAuthGuard();
        if (!$authGuard->hasAccess() && $this->userRole !== 'campus_admin') {
            http_response_code(403);
            echo json_encode([
                "error" => "You don't have the privilege to delete this program"
            ]);
            exit;
        }
        $programService = new ProgramService();
        $deleted = $programService->deleteProgram($id);
        echo json_encode([
            "success" => true,
            "message" => $deleted ? "Program successfully deleted" : "No changes has been saved",
        ]);
    }

    public function getProgramsByDepartmentId($departmentId)
    {
        $authGuard = new AdminAuthGuard();
        if (!$authGuard->hasAccess()) {
            http_response_code(403);
            echo json_encode([
                "error" => "You are not allowed to access this resource"
            ]);
            exit;
        }
        $programService = new ProgramService();
        $programs = $programService->selectAllByDepartmentId($departmentId);

        header('Content-Type: application/json');
        echo json_encode([
            "success" => true,
            "data" => $programs
        ]);
    }
}
