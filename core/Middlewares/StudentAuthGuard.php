<?php

namespace Core\Middlewares;

class StudentAuthGuard
{
    public function check(): bool
    {
        $userSession = $_SESSION['user'] ?? null;
        if ($userSession !== null && $userSession['role'] !== 'student') {
            header("Location: " . BASE_URL . "/admin/dashboard");
            exit;
        }
        return true;
    }

    public function hasAccess(): bool
    {
        $userSession = $_SESSION['user'] ?? null;
        if ($userSession !== null && $userSession['role'] === 'student') {
            return true;
        }
        return false;
    }
}
