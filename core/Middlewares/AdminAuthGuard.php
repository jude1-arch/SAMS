<?php

namespace Core\Middlewares;

class AdminAuthGuard
{
    public function check(): bool
    {
        $userRole = session('user,role');
        if ($userRole === null) {
            return false;
        } else if ($userRole === 'student') {
            errorPage(403);
        }
        return true;
    }

    public function hasAccess(): bool
    {
        $userRole = session('user,role');
        if (
            $userRole === 'campus_admin' ||
            $userRole === 'head_admin' ||
            $userRole === 'superadmin'
        ) {
            return true;
        }
        return false;
    }
}
