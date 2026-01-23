<?php

namespace Core\Controllers;

use Core\Middlewares\AdminAuthGuard;
use Core\Renderer;
use Core\Repositories\CampusRepo;

class CampusAdminController
{
    public function index()
    {
        if ((new AdminAuthGuard())->isHeadAdmin() === false) {
            errorPage(403);
        }
        $csrfController = new CsrfController();
        $csrfToken = $csrfController->generateCsrfToken();
        $campuses = (new CampusRepo())->getIdNamesForSelect();
        Renderer::view('admin/user-management/campus-admins/index', [
            "title" => "Campus Admins",
            'description' => 'Manage campus administrators',
            "csrfToken" => $csrfToken['csrfToken'],
            "campuses" => $campuses
        ], 'private-layout', ['admin/campus-admins/index']);
    }

    public function createCampusAdmin()
    {
        if ((new AdminAuthGuard())->isHeadAdmin() === false) {
            errorPage(403);
        }

        $firstName = trim($_POST['first-name'] ?? '');
        $middleName = trim($_POST['middle-name'] ?? '');
        $lastName = trim($_POST['last-name'] ?? '');
        $campusId = (int)($_POST['campus'] ?? 0);
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        $fieldErrors = [];
        if (preg_match('/\d/', $firstName)) {
        $fieldErrors['first-name-err'] = 'First Name cannot contain numbers.';
        }
        if (preg_match('/\d/', $middleName)) {
            $fieldErrors['middle-name-err'] = 'Middle Name cannot contain numbers.';
        }
        if (preg_match('/\d/', $lastName)) {
            $fieldErrors['last-name-err'] = 'Last Name cannot contain numbers.';
        }
        if (empty($firstName)) {
            $fieldErrors['first-name-err'] = "First name is required";
        }
        if (empty($lastName)) {
            $fieldErrors['last-name-err'] = "Last name is required";
        }
        if (empty($campusId) || $campusId <= 0) {
            $fieldErrors['campus-err'] = "Campus is required";
        }
        if (empty($username)) {
            $fieldErrors['username-err'] = "Username is required";
        }
        if (empty($password)) {
            $fieldErrors['password-err'] = "Password is required";
        } elseif (strlen($password) < 8) {
            $fieldErrors['password-err'] = "Password must be at least 8 characters long";
        } elseif (!preg_match('/[A-Za-z0-9]/', $password)) {  // Check for at least one letter or number
            $fieldErrors['password-err'] = "Password must contain at least one letter or number";
        } elseif (!preg_match('/[^\w\s]/', $password)) {  // Check for at least one special character
            $fieldErrors['password-err'] = "Password must contain at least one special character";
        }
        $userRepo = new \Core\Repositories\UserRepo();
        if ($userRepo->existsByUsername($username)) {
            $fieldErrors['username-err'] = "Username is already taken";
        }
        $adminProfileRepo = new \Core\Repositories\AdminProfileRepo();
        if ($adminProfileRepo->existsByName("$firstName $lastName")) {
            $fieldErrors['last-name-err'] = "A campus admin with the same name already exists";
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
        $db = new \Core\Database();
        $pdo = $db->db();
        $pdo->beginTransaction();
        try {
            $campusAdminRepo = new \Core\Repositories\CampusAdminRepo();
            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
            $userId = $campusAdminRepo->create([
                "username" => $username,
                "password" => $hashedPassword,
                "campusId" => $campusId,
            ]);
            $adminProfileRepo->create([
                "userId" => $userId,
                "firstName" => $firstName,
                "middleName" => $middleName,
                "lastName" => $lastName,
            ]);
            $pdo->commit();
            $activityLogService = new \Core\Services\ActivityLogService();
            $activityLogService->log('CREATE_CAMPUS_ADMIN', 'User', $userId, 'Created new campus admin', [
                'firstName' => $firstName,
                'middleName' => $middleName,
                'lastName' => $lastName,
                'campusId' => $campusId,
                'username' => $username,
            ], session('user,id'));
            echo json_encode([
                "success" => true,
                "message" => "Campus admin created successfully",
            ]);
            exit;
        } catch (\Exception $e) {
            $pdo->rollBack();
            http_response_code(500);
            echo json_encode([
                "success" => false,
                "error" => "An error occurred while creating the campus admin. Please try again.",
            ]);
            exit;
        }
    }

    public function getCampusAdmins()
    {
        if ((new AdminAuthGuard())->isHeadAdmin() === false) {
            errorPage(403);
        }

        echo json_encode((new \Core\Repositories\UserRepo())->findAllCampusAdmins($_GET));
    }

    public function getCampusAdminById($id)
    {
        if ((new AdminAuthGuard())->isHeadAdmin() === false) {
            errorPage(403);
        }

        $campusAdmin = (new \Core\Repositories\CampusAdminRepo())->findOneByUserId($id);
        if (!$campusAdmin) {
            http_response_code(404);
            echo json_encode([
                "success" => false,
                "error" => "Campus admin not found",
            ]);
            exit;
        }
        echo json_encode([
            "success" => true,
            "data" => $campusAdmin,
        ]);
    }

    public function updateCampusAdmin($id)
    {
        if ((new AdminAuthGuard())->isHeadAdmin() === false) {
            errorPage(403);
        }

        $data = json_decode(file_get_contents('php://input'), true);
        if (!$data) {
            http_response_code(400);
            echo json_encode([
                "success" => false,
                "error" => "Invalid request",
            ]);
            exit;
        }
        $firstName = trim($data['e-first-name'] ?? '');
        $middleName = trim($data['e-middle-name'] ?? '');
        $lastName = trim($data['e-last-name'] ?? '');
        $campusId = (int)($data['e-campus'] ?? 0);
        $username = trim($data['e-username'] ?? '');

        $fieldErrors = [];

        if (preg_match('/\d/', $firstName)) {
        $fieldErrors['e-first-name-err'] = 'First Name cannot contain numbers.';
        }
        if (preg_match('/\d/', $middleName)) {
            $fieldErrors['e-middle-name-err'] = 'Middle Name cannot contain numbers.';
        }
        if (preg_match('/\d/', $lastName)) {
            $fieldErrors['e-last-name-err'] = 'Last Name cannot contain numbers.';
        }
        if (empty($firstName)) {
            $fieldErrors['e-first-name-err'] = "First name is required";
        }
        if (empty($lastName)) {
            $fieldErrors['e-last-name-err'] = "Last name is required";
        }
        if (empty($campusId) || $campusId <= 0) {
            $fieldErrors['campus-err'] = "Campus is required";
        }
        if (empty($username)) {
            $fieldErrors['e-username-err'] = "Username is required";
        }

        $userRepo = new \Core\Repositories\UserRepo();
        if ($userRepo->existsByUsernameExclUserId($username, $id)) {
            $fieldErrors['e-username-err'] = "Username is already taken";
        }
        $adminProfileRepo = new \Core\Repositories\AdminProfileRepo();
        if ($adminProfileRepo->existsByNameExclUserId("$firstName $lastName", $id)) {
            $fieldErrors['e-last-name-err'] = "A campus admin with the same name already exists";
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
        $db = new \Core\Database();
        $pdo = $db->db();
        $pdo->beginTransaction();
        try {
            $userRepo->updateByUserId([
                "username" => $username,
                "campusId" => $campusId,
            ], $id);
            $adminProfileRepo->updateByUserId($id, [
                "firstName" => $firstName,
                "middleName" => $middleName,
                "lastName" => $lastName,
            ]);
            $pdo->commit();
            $activityLogService = new \Core\Services\ActivityLogService();
            $activityLogService->log('UPDATE_CAMPUS_ADMIN', 'User', $id, 'Updated campus admin details', [
                'firstName' => $firstName,
                'middleName' => $middleName,
                'lastName' => $lastName,
                'campusId' => $campusId,
                'username' => $username,
            ], session('user,id'));
            echo json_encode([
                "success" => true,
                "message" => "Campus admin updated successfully",
            ]);
            exit;
        } catch (\Exception $e) {
            $pdo->rollBack();
            http_response_code(500);
            echo json_encode([
                "success" => false,
                "error" => "An error occurred while updating the campus admin. Please try again.",
            ]);
            exit;
        }
    }

    public function deleteCampusAdmin($id)
    {
        if ((new AdminAuthGuard())->isHeadAdmin() === false) {
            errorPage(403);
        }

        $campusAdminRepo = new \Core\Repositories\CampusAdminRepo();
        $campusAdmin = $campusAdminRepo->findOneByUserId($id);
        if (!$campusAdmin) {
            http_response_code(404);
            echo json_encode([
                "success" => false,
                "error" => "Campus admin not found",
            ]);
            exit;
        }
        $userRepo = new \Core\Repositories\UserRepo();
        $userRepo->deleteByUserId($id);
        $activityLogService = new \Core\Services\ActivityLogService();
        $activityLogService->log('DELETE_CAMPUS_ADMIN', 'User', $id, 'Deleted campus admin', null, session('user,id'));
        echo json_encode([
            "success" => true,
            "message" => "Campus admin deleted successfully",
        ]);
    }

    public function resetCampusAdminPassword($id)
    {
        if ((new AdminAuthGuard())->isHeadAdmin() === false) {
            errorPage(403);
        }

        $campusAdminRepo = new \Core\Repositories\CampusAdminRepo();
        $campusAdmin = $campusAdminRepo->findOneByUserId($id);
        if (!$campusAdmin) {
            http_response_code(404);
            echo json_encode([
                "success" => false,
                "error" => "Campus admin not found",
            ]);
            exit;
        }
        $newPassword = DEFAULT_CAMPUS_ADMIN_PASSWORD;
        $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);
        $userRepo = new \Core\Repositories\UserRepo();
        $userRepo->updatePasswordByUserId($id, $hashedPassword);
        $activityLogService = new \Core\Services\ActivityLogService();
        $activityLogService->log('RESET_CAMPUS_ADMIN_PASSWORD', 'User', $id, 'Reset campus admin password', [
            'newPassword' => $newPassword,
        ], session('user,id'));
        echo json_encode([
            "success" => true,
            "message" => "Password reset successfully to '" . $newPassword . "'",
        ]);
    }

    public function deactivateCampusAdmin($id)
    {
        if ((new AdminAuthGuard())->isHeadAdmin() === false) {
            errorPage(403);
        }

        $campusAdminRepo = new \Core\Repositories\CampusAdminRepo();
        $campusAdmin = $campusAdminRepo->findOneByUserId($id);
        if (!$campusAdmin) {
            http_response_code(404);
            echo json_encode([
                "success" => false,
                "error" => "Campus admin not found",
            ]);
            exit;
        }
        $userRepo = new \Core\Repositories\UserRepo();
        $userRepo->deactivateByUserId($id);
        $activityLogService = new \Core\Services\ActivityLogService();
        $activityLogService->log('DEACTIVATE_CAMPUS_ADMIN', 'User', $id, 'Deactivated campus admin', null, session('user,id'));
        echo json_encode([
            "success" => true,
            "message" => "Campus admin deactivated successfully",
        ]);
    }

    public function activateCampusAdmin($id)
    {
        if ((new AdminAuthGuard())->isHeadAdmin() === false) {
            errorPage(403);
        }

        $campusAdminRepo = new \Core\Repositories\CampusAdminRepo();
        $campusAdmin = $campusAdminRepo->findOneByUserId($id);
        if (!$campusAdmin) {
            http_response_code(404);
            echo json_encode([
                "success" => false,
                "error" => "Campus admin not found",
            ]);
            exit;
        }
        $userRepo = new \Core\Repositories\UserRepo();
        $userRepo->activateByUserId($id);
        $activityLogService = new \Core\Services\ActivityLogService();
        $activityLogService->log('ACTIVATE_CAMPUS_ADMIN', 'User', $id, 'Activated campus admin', null, session('user,id'));
        echo json_encode([
            "success" => true,
            "message" => "Campus admin activated successfully",
        ]);
    }
}
