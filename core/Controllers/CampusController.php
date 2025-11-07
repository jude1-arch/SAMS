<?php

namespace Core\Controllers;

use Core\Middlewares\AdminAuthGuard;
use Core\Renderer;
use Core\Services\CampusService;
use Core\Services\ActivityLogService;
use Core\Controllers\CsrfController;

class CampusController
{
    private $userRole = null;
    public function __construct()
    {
        $this->userRole = session('user,role');
    }
    public function index()
    {
        $authGuard = new AdminAuthGuard();
        if (!$authGuard->check()) {
            header("Location: " . BASE_URL . "/auth/login");
            exit;
        }
        if (!$authGuard->hasAccess() || $this->userRole !== 'head_admin') {
            errorPage(403);
        }
        $title = "Campuses";
        $description = "Manage campus profiles and basic information";
        $csrfController = new CsrfController();
        $csrfToken = $csrfController->generateCsrfToken();

        Renderer::view("admin/campuses/index", [
            "title" => $title,
            "description" => $description,
            "csrfToken" => $csrfToken['csrfToken'],
        ], 'private-layout', ['admin/campuses/index']);
    }

    public function getCampuses()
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

        $campusService = new CampusService();

        $data = $campusService->getCampuses($page, $limit, $search, $sortColumn, $sortOrder);

        header('Content-Type: application/json');
        echo json_encode($data);
    }

    public function getCampusById($id)
    {
        $authGuard = new AdminAuthGuard();
        if (!$authGuard->hasAccess()) {
            http_response_code(403);
            echo json_encode([
                "error" => "You are not allowed to access this resource"
            ]);
            exit;
        }
        $campusService = new CampusService();

        $data = $campusService->getCampusById($id);

        header('Content-Type: application/json');
        echo json_encode($data);
    }

    public function createCampus()
    {
        $csrfToken = $_POST['_csrf_token'] ?? null;

        $csrfController = new CsrfController();
        $csrfController->validateCsrfToken($csrfToken);
        $newCsrfToken = $csrfController->generateCsrfToken()['csrfToken'];
        header("X-CSRF-Token: $newCsrfToken");

        $authGuard = new AdminAuthGuard();
        if (!$authGuard->hasAccess()) {
            http_response_code(403);
            echo json_encode([
                "error" => "You don't have the privilege to create a campus"
            ]);
            exit;
        }

        $name = trim($_POST['name']);
        $address = trim($_POST['address']);
        $fieldErrors = [];
        if (empty($name) || empty($address)) {
            if (empty($name)) {
                $fieldErrors['name-err'] = "Campus Name is required";
            } else if (strlen($name) > 100) {
                $fieldErrors['name-err'] = "Campus Name cannot exceed 100 characters";
            }
            if (empty($address)) {
                $fieldErrors['address-err'] = "Campus Address is required";
            } else if (strlen($address) > 255) {
                $fieldErrors['name-err'] = "Campus Address cannot exceed 255 characters";
            }
            http_response_code(422);
            echo json_encode([
                "success" => false,
                "error" => "Validation error. Please check your form and try again",
                "field_errors" => $fieldErrors,
            ]);
            exit;
        }

        $campusService = new CampusService();
        $campusId = $campusService->createCampus($name, $address);

        $activityLogService = new ActivityLogService();
        $activityLogService->logCreate('Campus', $campusId, ['name' => $name, 'address' => $address]);

        echo json_encode([
            "success" => true,
            "message" => "Campus successfully created",
        ]);
    }

    public function updateCampus($id)
    {
        $rawData = file_get_contents("php://input");
        $data = json_decode($rawData, true);

        $csrfToken = $data['_csrf_token'] ?? null;

        $csrfController = new CsrfController();
        $csrfController->validateCsrfToken($csrfToken);
        $newCsrfToken = $csrfController->generateCsrfToken()['csrfToken'];
        header("X-CSRF-Token: $newCsrfToken");

        $authGuard = new AdminAuthGuard();
        if (!$authGuard->hasAccess()) {
            http_response_code(403);
            echo json_encode([
                "error" => "You don't have the privilege to update this campus"
            ]);
            exit;
        }
        $name = trim($data['e-name']);
        $address = trim($data['e-address']);
        $fieldErrors = [];
        if (empty($name) || empty($address)) {
            if (empty($name)) {
                $fieldErrors['e-name-err'] = "Campus Name is required";
            } else if (strlen($name) > 100) {
                $fieldErrors['e-name-err'] = "Campus Name cannot exceed 100 characters";
            }
            if (empty($address)) {
                $fieldErrors['e-address-err'] = "Campus Address is required";
            } else if (strlen($address) > 255) {
                $fieldErrors['e-name-err'] = "Campus Address cannot exceed 255 characters";
            }
            http_response_code(422);
            echo json_encode([
                "success" => false,
                "error" => "Validation error. Please check your form and try again",
                "field_errors" => $fieldErrors,
            ]);
            exit;
        }

        $campusService = new CampusService();
        $updated = $campusService->updateCampus($id, $name, $address);
        echo json_encode([
            "success" => true,
            "message" => $updated ? "Campus successfully updated" : "No changes has been saved",
        ]);
    }

    public function deleteCampus($id)
    {
        $authGuard = new AdminAuthGuard();
        if (!$authGuard->hasAccess()) {
            http_response_code(403);
            echo json_encode([
                "error" => "You don't have the privilege to delete this campus"
            ]);
            exit;
        }
        $campusService = new CampusService();
        $deleted = $campusService->deleteCampus($id);
        echo json_encode([
            "success" => true,
            "message" => $deleted ? "Campus successfully deleted" : "No changes has been saved",
        ]);
    }

    public function getAllCampuses()
    {
        $authGuard = new AdminAuthGuard();
        if (!$authGuard->hasAccess()) {
            http_response_code(403);
            echo json_encode([
                "error" => "You are not allowed to access this resource"
            ]);
            exit;
        }
        $campusService = new CampusService();

        $data = $campusService->getAllCampuses();

        header('Content-Type: application/json');
        echo json_encode($data);
    }
}
