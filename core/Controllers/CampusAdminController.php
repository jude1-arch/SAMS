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
    }

    public function updateCampusAdmin($id)
    {
        if ((new AdminAuthGuard())->isHeadAdmin() === false) {
            errorPage(403);
        }
    }

    public function deleteCampusAdmin($id)
    {
        if ((new AdminAuthGuard())->isHeadAdmin() === false) {
            errorPage(403);
        }
    }
}
