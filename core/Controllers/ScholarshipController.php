<?php

namespace Core\Controllers;

use Core\Middlewares\AdminAuthGuard;
use Core\Renderer;
use Core\Repositories\InAppNotificationRepo;
use Core\Repositories\ScholarshipRepo;
use Core\Services\ScholarshipService;

class ScholarshipController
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
        $title = "Scholarship Listings";
        $jsFile = 'index';
        if ($this->userRole === 'campus_admin') {
            $description = "Manage available scholarships and requirements.";
            $jsFile = 'index.campus.admin';
        } else {
            $description = "Available scholarships and requirements.";
        }
        $csrfController = new CsrfController();
        $csrfToken = $csrfController->generateCsrfToken();

        if (!empty($_GET['notif'])) {
            $notifId = $_GET['notif'];
            $inAppNotifRepo = new InAppNotificationRepo();
            $inAppNotifRepo->updateToRead($notifId);
            header('Location: ' . BASE_URL . '/admin/master-files/scholarship-listings');
        }
        Renderer::view("admin/scholarship-listings/index", [
            "title" => $title,
            "description" => $description,
            "csrfToken" => $csrfToken['csrfToken'],
        ], 'private-layout', ["admin/scholarship-listings/$jsFile"]);
    }

    public function getScholarships()
    {
        $authGuard = new AdminAuthGuard();
        if (!$authGuard->hasAccess()) {
            http_response_code(403);
            echo json_encode([
                "error" => "You are not allowed to access this resource"
            ]);
            exit;
        }

        $scholarshipService = new ScholarshipService();
        $campusId = $this->userRole === 'campus_admin' ? $this->campusId : null;
        $data = $scholarshipService->getScholarships($_GET, 'current', $campusId);

        header('Content-Type: application/json');
        echo json_encode($data);
    }

    public function getPreviousSemScholarships()
    {
        $authGuard = new AdminAuthGuard();
        if (!$authGuard->hasAccess()) {
            http_response_code(403);
            echo json_encode([
                "error" => "You are not allowed to access this resource"
            ]);
            exit;
        }

        $scholarshipService = new ScholarshipService();
        $campusId = $this->userRole === 'campus_admin' ? $this->campusId : null;
        $data = $scholarshipService->getScholarships($_GET, 'previous', $campusId);

        header('Content-Type: application/json');
        echo json_encode($data);
    }

    public function getScholarshipById($id)
    {
        $authGuard = new AdminAuthGuard();
        if (!$authGuard->hasAccess()) {
            http_response_code(403);
            echo json_encode([
                "error" => "You are not allowed to access this resource"
            ]);
            exit;
        }
        $scholarshipService = new ScholarshipService();
        $data = $scholarshipService->getScholarshipById($id);

        header('Content-Type: application/json');
        echo json_encode($data);
    }

    public function createScholarship()
    {
        $authGuard = new AdminAuthGuard();
        if (!$authGuard->hasAccess() && $this->userRole !== 'campus_admin') {
            http_response_code(403);
            echo json_encode([
                "error" => "You don't have the privilege to create a scholarship"
            ]);
            exit;
        }
        $name = trim($_POST['name'] ?? "");
        $description = trim($_POST['description'] ?? "");
        $details = trim($_POST['details'] ?? "");
        $deadline = trim($_POST['deadline'] ?? "");
        $amount = $_POST['amount'] ?? 0;
        $sponsor = trim($_POST['sponsor'] ?? "");
        $type = trim($_POST['type'] ?? "");
        $isRenewable = !empty($_POST['is-renewable']) ? 1 : 0;
        $isExclusive = !empty($_POST['is-exclusive']) ? 1 : 0;
        $offerType = trim($_POST['offer-type'] ?? "");
        $campusId = $this->campusId;
        $requirements = json_decode($_POST['requirements']) ?? [];

        $this->validateFields($name,  $description,  $details,  $deadline,  $amount,  $sponsor,  $type,  $offerType,  $requirements);

        $scholarshipService = new ScholarshipService();
        $scholarshipService->createScholarship($name,  $description,  $details,  $deadline,  $amount,  $sponsor,  $type,  $isRenewable,  $isExclusive,  $offerType,  $campusId,  $requirements);
        echo json_encode([
            "success" => true,
            "message" => "Scholarship successfully created",
        ]);
    }

    public function updateScholarship($id)
    {
        $authGuard = new AdminAuthGuard();
        if (!$authGuard->hasAccess() && $this->userRole !== 'campus_admin') {
            http_response_code(403);
            echo json_encode([
                "error" => "You don't have the privilege to create a scholarship"
            ]);
            exit;
        }
        $rawData = file_get_contents("php://input");
        $data = json_decode($rawData, true);

        $name = trim($data['e-name'] ?? "");
        $description = trim($data['e-description'] ?? "");
        $details = trim($data['e-details'] ?? "");
        $deadline = trim($data['e-deadline'] ?? "");
        $amount = $data['e-amount'] ?? 0;
        $sponsor = trim($data['e-sponsor'] ?? "");
        $type = trim($data['e-type'] ?? "");
        $isRenewable = isset($data['e-is-renewable']) ? 1 : 0;
        $isExclusive = isset($data['e-is-exclusive']) ? 1 : 0;
        $offerType = trim($data['e-offer-type'] ?? "");
        $campusId = $this->campusId;
        $requirements = json_decode($data['e-requirements']) ?? [];

        $this->validateFields($name,  $description,  $details,  $deadline,  $amount,  $sponsor,  $type,  $offerType,  $requirements, "e-");

        $scholarshipService = new ScholarshipService();
        $updated = $scholarshipService->updateScholarship($name,  $description,  $details,  $deadline,  $amount,  $sponsor,  $type,  $isRenewable,  $isExclusive,  $offerType,  $campusId,  $requirements, $id);
        echo json_encode([
            "success" => true,
            "message" => $updated ? "Scholarship successfully updated" : "No changes has been saved",
        ]);
    }

    public function activateScholarship($id)
    {
        $authGuard = new AdminAuthGuard();
        if (!$authGuard->hasAccess() && $this->userRole !== 'head_admin') {
            http_response_code(403);
            echo json_encode([
                "error" => "You don't have the privilege to activate this scholarship"
            ]);
            exit;
        }
        $scholarshipService = new ScholarshipService();
        $deleted = $scholarshipService->activateScholarship($id);
        echo json_encode([
            "success" => true,
            "message" => $deleted ? "Scholarship successfully activated" : "No changes has been saved",
        ]);
    }

    public function deactivateScholarship($id)
    {
        $authGuard = new AdminAuthGuard();
        if (!$authGuard->hasAccess() && $this->userRole !== 'head_admin') {
            http_response_code(403);
            echo json_encode([
                "error" => "You don't have the privilege to deactivate this scholarship"
            ]);
            exit;
        }
        $scholarshipService = new ScholarshipService();
        $deleted = $scholarshipService->deactivateScholarship($id);
        echo json_encode([
            "success" => true,
            "message" => $deleted ? "Scholarship successfully deactivated" : "No changes has been saved",
        ]);
    }

    private function validateFields(string $name, string $description, string $details, string $deadline, string $amount, string $sponsor, string $type, string $offerType, array|null $requirements, string $suffix = "")
    {
        $fieldErrors = [];
        if (empty($name) || empty($description) || empty($details) || empty($deadline) || $amount <= 0  || empty($sponsor) || empty($type) || empty($offerType)) {
            if (empty($name)) {
        $fieldErrors[$suffix . 'name-err'] = "Scholarship Name is required";
        } elseif (!preg_match("/^[a-zA-Z\s]+$/", $name)) {
            // Regular expression to check if name contains only letters and spaces
            $fieldErrors[$suffix . 'name-err'] = "Scholarship Name must not contain numbers or special characters";
        }
            if (empty($description)) {
                $fieldErrors[$suffix . 'description-err'] = "Description is required";
            }
            if (empty($details)) {
                $fieldErrors[$suffix . 'details-err'] = "Details are required";
            }
            if (empty($deadline)) {
                $fieldErrors[$suffix . 'deadline-err'] = "Deadline is required";
            }
            if (empty($amount)) {
            $fieldErrors[$suffix . 'amount-err'] = "Amount is required";
        } elseif (!is_numeric($amount)) {
            // Check if amount is numeric
            $fieldErrors[$suffix . 'amount-err'] = "Amount must be a valid number";
        } elseif ($amount <= 0) {
            $fieldErrors[$suffix . 'amount-err'] = "Amount must be greater than 0";
        }
            if (empty($sponsor)) {
                $fieldErrors[$suffix . 'sponsor-err'] = "Sponsor is required";
            }elseif (!preg_match("/^[a-zA-Z\s]+$/", $sponsor)) {
            // Regular expression to check if sponsor contains only letters and spaces
            $fieldErrors[$suffix . 'sponsor-err'] = "Sponsor name must not contain numbers or special characters";
        }
            if (empty($type)) {
                $fieldErrors[$suffix . 'type-err'] = "Type is required";
            }
            if (empty($offerType)) {
                $fieldErrors[$suffix . 'offer-type-err'] = "Offer type is required";
            }
        }
        if ($requirements && count($requirements) === 0) {
        $fieldErrors[$suffix . 'requirements-err'] = "At least one requirement is required";
    } else if ($requirements) {
        foreach ($requirements as $key => $value) {
            if (trim($value) == "") {
                $fieldErrors[$suffix . 'requirements-' . ($key + 1) . '-err'] = "This field is required";
            } 
        }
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
