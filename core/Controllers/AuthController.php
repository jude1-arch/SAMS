<?php

namespace Core\Controllers;

use Core\Middlewares\GuestAuthGuard;
use Core\Middlewares\RateLimiter;
use Core\Renderer;
use Core\Repositories\AdminProfileRepo;
use Core\Repositories\StudentRepo;
use Core\Repositories\UserRepo;
use Core\Services\AuthService;
use Core\Services\ActivityLogService;
use Core\Mailer;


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
        $rememberMe = isset($_POST['remember-me']) && $_POST['remember-me'] === 'on';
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
        $activityLogService = new ActivityLogService();

        try {
            $ipAddress = getClientIp();
            $user = $authService->validateByUsername($username, $ipAddress);

            $hashedPassword = $user->password;
            $authService->validateByPassword($password, $hashedPassword, $user->id);
        } catch (\Exception $e) {
            $activityLogService->logLogin(null, $username, false);
            throw $e;
        }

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
        $authService->generateSession($user->username, $user->id, $profile->first_name, $profile->middle_name, $profile->last_name, $userRole, $user->campus_id ?? null, $user->campus ?? null, $profile->id_number ?? null, $profile->avatar ?? null);

        $authService->setRememberMeCookie($user->id, $rememberMe);

        $activityLogService = new ActivityLogService();
        $activityLogService->logLogin($user->id, $user->username, true);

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
        $userId = session('user,id');
        $username = session('user,username');

        if ($userId && $username) {
            $activityLogService = new ActivityLogService();
            $activityLogService->logLogout($userId, $username);
        }

        $authService = new AuthService();
        if ($userId) {
            $userRepo = new UserRepo();
            $userRepo->clearRememberToken($userId);
        }

        $userRole = session('user,role');
        $authService->logout();
        $redirectTo = BASE_URL . "/auth/login";
        if ($userRole === 'student') {
            $redirectTo = BASE_URL;
        }
        header("Location: $redirectTo");
    }

    public function forgotPassword()
    {
        $guestGuard = new GuestAuthGuard();
        if (!$guestGuard->check()) {
            header("Location: " . (isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : BASE_URL));
            exit;
        }

        $csrfController = new CsrfController();
        $csrfToken = $csrfController->generateCsrfToken();
        Renderer::view("auth/forgot-password", [
            "title" => "Forgot Password",
            "csrfToken" => $csrfToken['csrfToken'],
        ], 'public-layout', ["auth/forgot-password/index"]);
    }

    public function submitForgotPassword()
    {
        $csrfToken = $_POST['_csrf_token'] ?? null;

        $csrfController = new CsrfController();
        $csrfController->validateCsrfToken($csrfToken);
        $newCsrfToken = $csrfController->generateCsrfToken()['csrfToken'];
        header("X-CSRF-Token: $newCsrfToken");

        $identifier = getClientIp();
        $rateLimiter = new RateLimiter();
        $rateLimiter->allow($identifier);

        $studentId = trim($_POST['student_id']);
        $email = trim($_POST['email']);
        $fieldErrors = [];

        if (empty($studentId) || empty($email)) {
            if (empty($studentId)) {
                $fieldErrors['student-id-err'] = "Student ID is required";
            }
            if (empty($email)) {
                $fieldErrors['email-err'] = "Email is required";
            }
            http_response_code(422);
            echo json_encode([
                "success" => false,
                "error" => "Validation error. Please check your form and try again",
                "field_errors" => $fieldErrors,
            ]);
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $fieldErrors['email-err'] = "Please enter a valid email address";
            http_response_code(422);
            echo json_encode([
                "success" => false,
                "error" => "Validation error. Please check your form and try again",
                "field_errors" => $fieldErrors,
            ]);
            exit;
        }

        $studentRepo = new StudentRepo();
        $student = $studentRepo->findByStudentIdAndEmail($studentId, $email);

        if (!$student) {
            $fieldErrors['student-id-err'] = "No account found with this Student ID and email combination";
            http_response_code(422);
            echo json_encode([
                "success" => false,
                "error" => "Student ID and email combination not found",
                "field_errors" => $fieldErrors,
            ]);
            exit;
        }

        if (!$student->user_id) {
            $fieldErrors['student-id-err'] = "This student account has not been activated yet. Please activate your account first.";
            http_response_code(422);
            echo json_encode([
                "success" => false,
                "error" => "Account not activated",
                "field_errors" => $fieldErrors,
            ]);
            exit;
        }

        $token = bin2hex(random_bytes(50));
        $expiresAt = date('Y-m-d H:i:s', strtotime('+1 hour'));

        $studentRepo->createPasswordReset($student->id, $email, $token, $expiresAt);

        $this->sendPasswordResetEmail($student, $token);

        $activityLogService = new ActivityLogService();
        $activityLogService->log(
            'PASSWORD_RESET_REQUESTED',
            'User',
            $student->user_id,
            "Password reset requested for student ID: $studentId"
        );

        echo json_encode([
            "success" => true,
            "message" => "A password reset link has been sent to your email address. Please check your inbox.",
        ]);
    }

    public function resetPassword()
    {
        $guestGuard = new GuestAuthGuard();
        if (!$guestGuard->check()) {
            header("Location: " . (isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : BASE_URL));
            exit;
        }

        $token = $_GET['token'] ?? '';

        if (empty($token)) {
            Renderer::view("auth/reset-password", [
                "title" => "Reset Password",
                "error" => "Invalid or missing reset token.",
            ], 'public-layout', ["auth/reset-password/index"]);
            return;
        }

        $studentRepo = new StudentRepo();
        $resetData = $studentRepo->findPasswordResetByToken($token);

        if (!$resetData) {
            Renderer::view("auth/reset-password", [
                "title" => "Reset Password",
                "error" => "This reset link is invalid or has expired. Please request a new password reset.",
            ], 'public-layout', ["auth/reset-password/index"]);
            return;
        }

        $csrfController = new CsrfController();
        $csrfToken = $csrfController->generateCsrfToken();

        $studentName = trim($resetData->first_name . ' ' . $resetData->last_name);

        Renderer::view("auth/reset-password", [
            "title" => "Reset Password",
            "csrfToken" => $csrfToken['csrfToken'],
            "token" => $token,
            "studentName" => $studentName,
        ], 'public-layout', ["auth/reset-password/index"]);
    }

    public function submitResetPassword()
    {
        $csrfToken = $_POST['_csrf_token'] ?? null;

        $csrfController = new CsrfController();
        $csrfController->validateCsrfToken($csrfToken);
        $newCsrfToken = $csrfController->generateCsrfToken()['csrfToken'];
        header("X-CSRF-Token: $newCsrfToken");

        $identifier = getClientIp();
        $rateLimiter = new RateLimiter();
        $rateLimiter->allow($identifier);

        $token = trim($_POST['token']);
        $password = trim($_POST['password']);
        $confirmPassword = trim($_POST['confirm_password']);
        $fieldErrors = [];

        if (empty($token) || empty($password) || empty($confirmPassword)) {
            if (empty($password)) {
                $fieldErrors['password-err'] = "Password is required";
            }
            if (empty($confirmPassword)) {
                $fieldErrors['confirm-password-err'] = "Password confirmation is required";
            }
            http_response_code(422);
            echo json_encode([
                "success" => false,
                "error" => "Validation error. Please check your form and try again",
                "field_errors" => $fieldErrors,
            ]);
            exit;
        }

        if (strlen($password) < 8) {
            $fieldErrors['password-err'] = "Password must be at least 8 characters long";
        }

        if ($password !== $confirmPassword) {
            $fieldErrors['confirm-password-err'] = "Passwords do not match";
        }

        if (!empty($fieldErrors)) {
            http_response_code(422);
            echo json_encode([
                "success" => false,
                "error" => "Validation error. Please check your form and try again",
                "field_errors" => $fieldErrors,
            ]);
            exit;
        }

        $studentRepo = new StudentRepo();
        $resetData = $studentRepo->findPasswordResetByToken($token);

        if (!$resetData) {
            http_response_code(422);
            echo json_encode([
                "success" => false,
                "error" => "This reset link is invalid or has expired. Please request a new password reset.",
            ]);
            exit;
        }

        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        $studentRepo->updatePasswordByUserId($resetData->user_id, $hashedPassword);
        $studentRepo->markPasswordResetAsUsed($token);

        $activityLogService = new ActivityLogService();
        $activityLogService->log(
            'PASSWORD_RESET_COMPLETED',
            'User',
            $resetData->user_id,
            "Password successfully reset for student ID: {$resetData->id_number}"
        );

        echo json_encode([
            "success" => true,
            "message" => "Your password has been successfully reset. You can now log in with your new password.",
            "redirectTo" => BASE_URL . "/auth/login"
        ]);
    }

    private function sendPasswordResetEmail($student, $token)
    {
        try {
            $mailer = new Mailer();
            $subject = "Password Reset Request - CSU Scholarship Portal";

            $studentName = trim($student->first_name . ' ' . $student->last_name);
            $resetLink = BASE_URL . '/auth/reset-password?token=' . $token;
            $logoUrl = BASE_URL . '/assets/images/png-csu-logo.png';

            $data = [
                "student_name" => $studentName,
                "student_id" => $student->id_number,
                "reset_link" => $resetLink,
                "link" => $resetLink,
                "link_text" => "Reset My Password",
                "logo_url" => $logoUrl,
            ];

            $mailer->sendTemplate(
                $student->email,
                $subject,
                'password-reset',
                $data
            );
        } catch (\Exception $e) {
            error_log("Error sending password reset email: " . $e->getMessage());
        }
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
