<?php

namespace Core\Controllers;

use Core\Middlewares\AdminAuthGuard;
use Core\Renderer;
use Core\Services\CampusService;
use Core\Services\DepartmentService;

class DepartmentController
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
        $title = "Departments";
        $jsFile = 'index';
        if ($this->userRole === 'campus_admin') {
            $description = "Manage academic departments within the campus";
            $jsFile = 'index.campus.admin';
        } else {
            $description = "Academic departments within each campus";
        }
        $csrfController = new CsrfController();
        $csrfToken = $csrfController->generateCsrfToken();
        $campuses = (new CampusService())->getAllCampuses();

        Renderer::view("admin/departments/index", [
            "title" => $title,
            "description" => $description,
            "csrfToken" => $csrfToken['csrfToken'],
            "campuses" => $campuses,
        ], 'private-layout', ["admin/departments/$jsFile"]);
    }

    public function getDepartments()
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

        $departmentService = new DepartmentService();
        if ($this->userRole === 'campus_admin') {
            $data = $departmentService->getDepartmentsByCampusId($page, $limit, $search, $sortColumn, $sortOrder, $this->campusId);
        } else {
            $data = $departmentService->getDepartments($page, $limit, $search, $sortColumn, $sortOrder, $campusId);
        }

        header('Content-Type: application/json');
        echo json_encode($data);
    }

    public function createDepartment()
{
    $authGuard = new AdminAuthGuard();
    
    // Check if the user has the required access
    if (!$authGuard->hasAccess() && $this->userRole !== 'campus_admin') {
        http_response_code(403);
        echo json_encode([
            "error" => "You don't have the privilege to create a department"
        ]);
        exit;
    }

    $code = trim($_POST['code']);
    $description = trim($_POST['description']);
    $fieldErrors = [];

    // Validate Department Code
    if (empty($code)) {
        $fieldErrors['code-err'] = "Department Code is required";
    } else if (strlen($code) > 100) {
        $fieldErrors['code-err'] = "Department Code cannot exceed 100 characters";
    } else if (preg_match('/\d/', $code)) {  // Check if the code contains numbers
        $fieldErrors['code-err'] = "Department Code cannot contain numbers";
    }

    // Validate Department Description
    if (empty($description)) {
        $fieldErrors['description-err'] = "Department Description is required";
    } else if (strlen($description) > 255) {
        $fieldErrors['description-err'] = "Department Description cannot exceed 255 characters";
    } else if (preg_match('/\d/', $description)) {  // Check if the description contains numbers
        $fieldErrors['description-err'] = "Department Description cannot contain numbers";
    }

    // If there are any validation errors, return them
    if (!empty($fieldErrors)) {
        http_response_code(422);
        echo json_encode([
            "success" => false,
            "error" => "Validation error. Please check your form and try again",
            "field_errors" => $fieldErrors,
        ]);
        exit;
    }

    // If validation passes, create the department
    $departmentService = new DepartmentService();
    $departmentService->createDepartment($code, $description, $this->campusId);

    echo json_encode([
        "success" => true,
        "message" => "Department successfully created",
    ]);
}


    public function getDepartmentById($id)
    {
        $authGuard = new AdminAuthGuard();
        if (!$authGuard->hasAccess()) {
            http_response_code(403);
            echo json_encode([
                "error" => "You are not allowed to access this resource"
            ]);
            exit;
        }
        $campusService = new DepartmentService();

        $data = $campusService->getDepartmentById($id);

        header('Content-Type: application/json');
        echo json_encode($data);
    }

   public function updateDepartment($id)
{
    $authGuard = new AdminAuthGuard();
    
    // Check if the user has the required access
    if (!$authGuard->hasAccess() && $this->userRole !== 'campus_admin') {
        http_response_code(403);
        echo json_encode([
            "error" => "You don't have the privilege to update this department"
        ]);
        exit;
    }

    $rawData = file_get_contents("php://input");
    $data = json_decode($rawData, true);

    $code = trim($data['e-code']);
    $description = trim($data['e-description']);
    $fieldErrors = [];

    // Validate Department Code
    if (empty($code)) {
        $fieldErrors['e-code-err'] = "Department Code is required";
    } else if (strlen($code) > 100) {
        $fieldErrors['e-code-err'] = "Department Code cannot exceed 10 characters";
    } else if (preg_match('/\d/', $code)) {  // Check if the code contains numbers
        $fieldErrors['e-code-err'] = "Department Code cannot contain numbers";
    }

    // Validate Department Description
    if (empty($description)) {
        $fieldErrors['e-description-err'] = "Department Description is required";
    } else if (strlen($description) > 255) {
        $fieldErrors['e-description-err'] = "Department Description cannot exceed 50 characters";
    } else if (preg_match('/\d/', $description)) {  // Check if the description contains numbers
        $fieldErrors['e-description-err'] = "Department Description cannot contain numbers";
    }

    // If there are validation errors, return them
    if (!empty($fieldErrors)) {
        http_response_code(422);
        echo json_encode([
            "success" => false,
            "error" => "Validation error. Please check your form and try again",
            "field_errors" => $fieldErrors,
        ]);
        exit;
    }

    // If validation passes, proceed to update the department
    $departmentService = new DepartmentService();
    $updated = $departmentService->updateDepartment($id, $code, $description, $this->campusId);

    echo json_encode([
        "success" => true,
        "message" => $updated ? "Department successfully updated" : "No changes have been saved",
    ]);
}

    public function deleteDepartment($id)
    {
        $authGuard = new AdminAuthGuard();
        if (!$authGuard->hasAccess() && $this->userRole !== 'campus_admin') {
            http_response_code(403);
            echo json_encode([
                "error" => "You don't have the privilege to delete this department"
            ]);
            exit;
        }
        $departmentService = new DepartmentService();
        $deleted = $departmentService->deleteDepartment($id, $this->campusId);
        echo json_encode([
            "success" => true,
            "message" => $deleted ? "Department successfully deleted" : "No changes has been saved",
        ]);
    }

    public function getDepartmentsByCampusId($campusId)
    {
        $authGuard = new AdminAuthGuard();
        if (!$authGuard->hasAccess()) {
            http_response_code(403);
            echo json_encode([
                "error" => "You are not allowed to access this resource"
            ]);
            exit;
        }
        $departmentService = new DepartmentService();
        $departments = $departmentService->selectAllByCampusId($campusId);
        header('Content-Type: application/json');
        echo json_encode([
            "success" => true,
            "data" => $departments,
        ]);
    }
}
