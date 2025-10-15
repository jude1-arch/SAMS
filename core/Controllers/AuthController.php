<?php

namespace Core\Controllers;

use Core\Middlewares\GuestAuthGuard;
use Core\Middlewares\RateLimiter;
use Core\Renderer;
use Core\Repositories\AdminProfileRepo;
use Core\Repositories\StudentRepo;
use Core\Repositories\UserRepo;
use Core\Services\AuthService;


class AuthController
{
    public function login()
    {
        $guestGuard = new GuestAuthGuard();
        if (!$guestGuard->check()) {
            header("Location: " . (isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : BASE_URL));
            exit;
        }

        $csrfController = new CsrfController();
        $csrfToken = $csrfController->generateCsrfToken();
        Renderer::view("auth/login", [
            "title" => "Login",
            "csrfToken" => $csrfToken['csrfToken'],
        ], 'public-layout', ["auth/login/index"]);
    }

    public function activate()
    {
        $guestGuard = new GuestAuthGuard();
        if (!$guestGuard->check()) {
            header("Location: " . (isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : BASE_URL));
            exit;
        }

        $csrfController = new CsrfController();
        $csrfToken = $csrfController->generateCsrfToken();
        Renderer::view("auth/activate", [
            "title" => "Activate Account",
            "csrfToken" => $csrfToken['csrfToken'],
        ], 'public-layout', ["auth/activate/index"]);
    }

    public function submitLogin()
    {
        $csrfToken = $_POST['_csrf_token'] ?? null;

        $csrfController = new CsrfController();
        $csrfController->validateCsrfToken($csrfToken);
        $newCsrfToken = $csrfController->generateCsrfToken()['csrfToken'];
        header("X-CSRF-Token: $newCsrfToken");

        $identifier = getClientIp();
        $rateLimiter = new RateLimiter();
        $rateLimiter->allow($identifier);

        $username = trim($_POST['username']);
        $password = trim($_POST['password']);
        $fieldErrors = [];
        if (empty($username) || empty($password)) {
            if (empty($username)) {
                $fieldErrors['username-err'] = "Username is required";
            }
            if (empty($password)) {
                $fieldErrors['password-err'] = "Password is required";
            }
            http_response_code(422);
            echo json_encode([
                "success" => false,
                "error" => "Validation error. Please check your form and try again",
                "field_errors" => $fieldErrors,
            ]);
            exit;
        }
        $authService = new AuthService();

        $ipAddress = getClientIp();
        $user = $authService->validateByUsername($username, $ipAddress);

        $hashedPassword = $user->password;
        $authService->validateByPassword($password, $hashedPassword, $user->id);

        $userRole = $user->role;
        if ($userRole === 'student') {
            $studentRepo = new StudentRepo();
            $profile = $studentRepo->findOneById($user->student_id);
            $redirectTo = BASE_URL . "/scholarships";
        } else {
            $adminProfileRepo = new AdminProfileRepo();
            $profile = $adminProfileRepo->findOneByUserId($user->id);
            $redirectTo = BASE_URL . "/admin/dashboard";
        }
        $authService->generateSession($user->username, $user->id, $profile->first_name, $profile->middle_name, $profile->last_name, $userRole, $user->campus_id ?? null, $user->campus ?? null, $profile->id_number ?? null);
        $csrfController->removeCsrfToken();
        echo json_encode([
            "success" => true,
            "message" => "Logged in successfully",
            "redirectTo" => $redirectTo
        ]);
    }

    public function submitActivation()
    {
        $idNo = trim($_POST['id-no']);
        $firstName = trim($_POST['first-name']);
        $lastName = trim($_POST['last-name']);
        $password = trim($_POST['password']);
        $fieldErrors = [];
        if (empty($idNo) || empty($firstName) || empty($lastName)) {
            if (empty($idNo)) {
                $fieldErrors['id-no-err'] = "ID No. is required";
            }
            if (empty($firstName)) {
                $fieldErrors['first-name-err'] = "First Name is required";
            }
            if (empty($lastName)) {
                $fieldErrors['last-name-err'] = "Last Name is required";
            }
            if (empty($password)) {
                $fieldErrors['password-err'] = "Password is required";
            }
            http_response_code(422);
            echo json_encode([
                "success" => false,
                "error" => "Validation error. Please check your form and try again",
                "field_errors" => $fieldErrors,
            ]);
            exit;
        }

        $authService = new AuthService();
        $authService->activate($idNo, $firstName, $lastName, $password);
        echo json_encode([
            "success" => true,
            "message" => "Account Verified. Please check your email to fully activate your account.",
            "redirectTo" => BASE_URL . '/auth/login'
        ]);
    }

    public function logout()
    {
        $authService = new AuthService();
        $userRole = session('user,role');
        $authService->logout();
        $redirectTo = BASE_URL . "/auth/login";
        if ($userRole === 'student') {
            $redirectTo = BASE_URL;
        }
        header("Location: $redirectTo");
    }

    public function verifyAccount()
    {
        $guestGuard = new GuestAuthGuard();
        if (!$guestGuard->check()) {
            header("Location: " . (isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : BASE_URL));
            exit;
        }

        $db = new \Core\Database();
        $stmt = $db->db()->prepare("SELECT * FROM student_account_activations WHERE auth_code = :auth_code AND email = :email AND is_used = 0");
        $stmt->execute([
            "auth_code" => $_GET['auth'] ?? '',
            "email" => $_GET['email'] ?? ''
        ]);
        $accountActivation = $stmt->fetch();

        if (!$accountActivation) {
            Renderer::view("auth/verify", [
                "title" => "Verify Account",
                "error" => "The verification link is invalid or has already been used.",
            ], 'public-layout');
            exit;
        }
        $pdo = new \Core\Database();
        $db = $pdo->db();
        $db->beginTransaction();
        try {
            $stmt = $db->prepare("UPDATE student_account_activations SET is_used = 1 WHERE id = :id");
            $stmt->execute([
                ":id" => $accountActivation->id
            ]);

            $studentRepo = new StudentRepo();
            $studentUserData = [
                "username" => $accountActivation->username,
                "password" => $accountActivation->password,
                "email_verified_at" => date('Y-m-d H:i:s'),
                "student_id" => $accountActivation->student_id,
                "campus_id" => $accountActivation->campus_id
            ];
            $studentRepo->createUser($studentUserData);
            $db->commit();
            Renderer::view("auth/verify", [
                "title" => "Verify Account",
                "success" => "Your account has been successfully verified. You can now log in.",
            ], 'public-layout');
        } catch (\Exception $e) {
            $db->rollBack();
            error_log("Error verifying account: " . $e->getMessage());
            Renderer::view("auth/verify", [
                "title" => "Verify Account",
                "error" => "An error occurred while verifying your account. Please try again later.",
            ], 'public-layout');
            exit;
        }
    }
}
