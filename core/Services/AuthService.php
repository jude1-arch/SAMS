<?php

namespace Core\Services;

use Core\Exceptions\InvalidCredentialsException;
use Core\Exceptions\TooManyFailedLoginsException;
use Core\Repositories\FloodControlRepo;
use Core\Repositories\UserRepo;
use DateInterval;
use DateTime;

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

    public function generateSession(string $username, int $userId, string $firstName, string|null $middleName, string $lastName, string $role, int|null $campusId, string|null $campus, string|null $studentIdNo)
    {
        session([
            'user' => [
                "id" => $userId,
                "username" => $username,
                "profile" => [
                    "firstName" => $firstName,
                    "middleName" => $middleName,
                    "lastName" => $lastName,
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
        session_destroy();
        session_write_close();
        session_start();
        session_regenerate_id(true);
        session('auth-logged-out', 'Successfully logged out');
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
}
