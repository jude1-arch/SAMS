<?php

namespace Core\Services;

use Core\Exceptions\DuplicateEntryException;
use Core\Exceptions\InvalidCredentialsException;
use Core\Exceptions\NotFoundException;
use Core\Exceptions\TooManyFailedLoginsException;
use Core\Mailer;
use Core\Repositories\FloodControlRepo;
use Core\Repositories\StudentRepo;
use Core\Repositories\UserRepo;
use DateInterval;
use DateTime;
use Exception;

class AuthService
{
    protected UserRepo $userRepo;
    public function __construct()
    {
        $this->userRepo = new UserRepo();
    }

    public function validateByUsername(string $username, string $ipAddress)
    {
        $user = $this->userRepo->findOneByUsername($username);
        if (!$user) {
            $this->floodControl(null, $ipAddress);
        }
        return $user;
    }

    public function validateByPassword(string $password, string $hashedPassword, int $userId)
    {
        $isPasswordMatched = password_verify($password, $hashedPassword);
        if (!$isPasswordMatched) {
            $this->floodControl($userId, null);
        }
    }

    public function generateSession(string $username, int $userId, string $firstName, string|null $middleName, string $lastName, string $role, int|null $campusId, string|null $campus, string|null $studentIdNo, string|null $avatar = null)
    {
        session([
            'user' => [
                "id" => $userId,
                "username" => $username,
                "profile" => [
                    "firstName" => $firstName,
                    "middleName" => $middleName,
                    "lastName" => $lastName,
                    "photo_avatar" => $avatar
                ],
                "campus_id" => $campusId,
                "role" => $role,
                "campus" => $campus,
                "studentIdNo" => $studentIdNo,
                "session_token" => password_hash($userId, PASSWORD_BCRYPT)
            ]
        ]);
    }

    public function logout()
    {
        $this->clearRememberMeCookie();
        session_destroy();
        session_write_close();
        session_start();
        session_regenerate_id(true);
        session('auth-logged-out', 'Successfully logged out');
    }

    public function generateRememberToken(): string
    {
        return bin2hex(random_bytes(50));
    }

    public function setRememberMeCookie(int $userId, bool $rememberMe = false)
    {
        if (!$rememberMe) {
            return;
        }

        $token = $this->generateRememberToken();
        $expiresAt = date('Y-m-d H:i:s', strtotime('+30 days'));

        $this->userRepo->storeRememberToken($userId, $token, $expiresAt);

        $cookieExpires = time() + (30 * 24 * 60 * 60);
        setcookie('remember_token', $token, $cookieExpires, '/', '', false, true);
    }

    public function checkRememberToken(): ?object
    {
        $token = $_COOKIE['remember_token'] ?? null;

        if (!$token) {
            return null;
        }

        $user = $this->userRepo->findByRememberToken($token);

        if (!$user) {
            $this->clearRememberMeCookie();
            return null;
        }

        return $user;
    }

    public function clearRememberMeCookie()
    {
        if (isset($_COOKIE['remember_token'])) {
            $this->userRepo->clearRememberTokenByToken($_COOKIE['remember_token']);
            setcookie('remember_token', '', time() - 3600, '/');
            unset($_COOKIE['remember_token']);
        }
    }

    private static function floodControl(int|null $userId, string|null $ipAddress)
    {
        $floodRepo = new FloodControlRepo();
        $flood = $userId !== null ? $floodRepo->findOneByUserId($userId) : $floodRepo->findOneByIpAddress($ipAddress);
        $now = strtotime("now");
        $failedCount = $flood->failed_count ?? 0;
        $retriesLeft = MAX_FAILED_LOGIN_ATTEMPT - ($failedCount + 1);
        if ($failedCount > 0) {
            $expiration = strtotime($flood->expires_at) ?? null;
            if ($failedCount >= 4 && $expiration <= $now) {
                $floodRepo->deleteByUserIdAndIpAddress($userId, $ipAddress);
                $failedCount = 0;
                $retriesLeft = MAX_FAILED_LOGIN_ATTEMPT - 1;
            } else if ($retriesLeft <= 0 && $expiration > $now) {
                $remaining = $expiration - $now;
                $minutes = intdiv($remaining, 60);
                $seconds = $remaining % 60;

                $minuteLabel = $minutes === 1 ? "minute" : "minutes";
                $secondLabel = $seconds === 1 ? "second" : "seconds";

                $timeParts = [];
                if ($minutes > 0) $timeParts[] = "$minutes $minuteLabel";
                if ($seconds > 0) $timeParts[] = "$seconds $secondLabel";

                $timeString = implode(" and ", $timeParts);
                throw new TooManyFailedLoginsException("Too many failed login attempts. Please try again after $timeString");
            }
        }

        $expiresAtMinutes = FAILED_LOGIN_ATTEMPT_EXPIRES;
        $expiresAt = date_add(new DateTime(), new DateInterval("PT{$expiresAtMinutes}M"))->format("Y-m-d H:i:s");
        if ($failedCount === 0) {
            $floodRepo->create($userId, $ipAddress, $expiresAt);
        } else {
            if ($userId !== null) {
                $floodRepo->updateByUserId($userId, $expiresAt);
            } else {
                $floodRepo->updateByIpAddress($ipAddress, $expiresAt);
            }
        }
        $ipAddressHasFail = $ipAddress !== null ? $floodRepo->findOneByIpAddress($ipAddress) : null;
        $userIdAddressHasFail = $userId !== null ? $floodRepo->findOneByUserId($userId) : null;
        if (isset($ipAddressHasFail->failed_count) || isset($userIdAddressHasFail->failed_count)) {
            throw new InvalidCredentialsException("Username or password is incorrect. Retries left: $retriesLeft");
        }
    }

    public function activate($idNo, $firstName, $lastName, $password)
    {
        $studentRepo = new StudentRepo();
        $existingStudent = $studentRepo->existsByUniqueFields($idNo, $firstName, $lastName);
        if (!$existingStudent) {
            throw new NotFoundException('The provided details doesn\'t match any records');
        }
        $hasAccout = $studentRepo->hasAccount($idNo);
        if ($hasAccout) {
            throw new DuplicateEntryException('The provided details is already activated. Please use the login to continue.');
        }
        $studentProfile = $studentRepo->findProfileByStudentId($idNo);
        $studentFullname = join(" ", array_filter([$studentProfile->first_name, $studentProfile->middle_name, $studentProfile->last_name]));
        $this->sendEmailToStudent('activation', $studentFullname, $studentProfile->email, $idNo, $password, $studentProfile->campus_id, $studentProfile->id);
        $activityLogService = new ActivityLogService();
        $activityLogService->log(
            'ACCOUNT_ACTIVATION',
            'User',
            null,
            "Account activated for student ID No: $idNo"
        );
        return true;
    }


    private function sendEmailToStudent($template, $fullname, $email, $idNo, $password, $campusId, $studentId)
    {
        try {
            $uniqueCode = substr(bin2hex(random_bytes(75)), 0, 200);
            $mailer = new Mailer();
            $subject = "Account Verification";
            $db = new \Core\Database();
            $stmt = $db->db()->prepare("INSERT INTO student_account_activations (student_id, username, password, campus_id, auth_code, email) VALUES (:student_id, :username, :password, :campus_id, :auth_code, :email)");
            $stmt->execute([
                ":student_id" => $studentId,
                ":username" => $idNo,
                ":password" => password_hash($password, PASSWORD_BCRYPT),
                ":campus_id" => $campusId,
                ":auth_code" => $uniqueCode,
                ":email" => $email
            ]);
            $data = [
                "student_name" => $fullname,
                "link" => BASE_URL . '/verify-account?auth=' . $uniqueCode . '&email=' . $email,
                "link_text" => "Activate Now"
            ];
            $mailer->sendTemplate(
                $email,
                $subject,
                $template,
                $data
            );
        } catch (Exception $e) {
            logError(join(" ", [$e->getMessage(), $e->getTraceAsString(), $e->getLine()]));
        }
    }
}
